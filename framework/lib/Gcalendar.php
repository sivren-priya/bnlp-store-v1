<?php
/**
	Library to use Google Calendar :)
	
	Format to use:
	
	$gc = load_class("Gcalendar");
	$gc->create_event("$project_code - Event Date", "Event Date for $project_code", "", $event_date, "10:00", $event_date, "11:00", "+05:30");
*/
class Gcalendar
{
	function __construct()
	{
		$new_path = BASEPATH.'lib';
		set_include_path(get_include_path() . PATH_SEPARATOR . $new_path);
		
		require_once BASEPATH.'lib/Zend/Loader.php';
		Zend_Loader::loadClass('Zend_Gdata');
		Zend_Loader::loadClass('Zend_Gdata_ClientLogin');
		Zend_Loader::loadClass('Zend_Gdata_Calendar');
		
		$user = get_option('google_calendar_email');
		$pass = get_option('google_calendar_password');
		$service = Zend_Gdata_Calendar::AUTH_SERVICE_NAME; // predefined service name for calendar
		
		try
		{
			$this->client = Zend_Gdata_ClientLogin::getHttpClient($user,$pass,$service);
		}
		catch(Exception $e)
		{
			flash_message('error', "Google Calendar - ".$e->getMessage());
		}
	}
	
	function create_event($title = '', $desc='', $where = '', $startDate = '2011-05-07', $startTime = '08:00', $endDate = '2011-05-07', $endTime = '09:00', $tzOffset = '+05:30')
	{
		if($this->client)
		{
			try
			{
				$gdataCal = new Zend_Gdata_Calendar($this->client);
				$newEvent = $gdataCal->newEventEntry();

				$newEvent->title = $gdataCal->newTitle($title);
				$newEvent->where = array($gdataCal->newWhere($where));
				$newEvent->content = $gdataCal->newContent("$desc");

				$when = $gdataCal->newWhen();
				$when->startTime = "{$startDate}T{$startTime}:00.000{$tzOffset}";
				$when->endTime = "{$endDate}T{$endTime}:00.000{$tzOffset}";
				$newEvent->when = array($when);

				// Upload the event to the calendar server
				// A copy of the event as it is recorded on the server is returned
				$createdEvent = $gdataCal->insertEvent($newEvent);
				//return $createdEvent->id->text;
				//Returns the edit URL which can be saved in the DB to be used later for purposes like delete/etc.
				return $eventEditUrl = $createdEvent->getLink('edit')->href;
			}
			catch(Exception $e)
			{
				flash_message('error', "Google Calendar - ".$e->getMessage());
			}
		}
		else
		{
			flash_message('error', "Google Calendar - Cannot create events without login authentication");
		}
	}
	
	function delete_event($eventEditUrl)
	{
		$gdataCal = new Zend_Gdata_Calendar($this->client);
		return $gdataCal->delete($eventEditUrl);
	}
	
	function update_event($event_url, $title = '', $desc='', $where = '', $startDate = '2011-05-07', $startTime = '08:00', $endDate = '2011-05-07', $endTime = '09:00', $tzOffset = '+05:30')
	{
		if($this->client)
		{
			try
			{
				$gdataCal = new Zend_Gdata_Calendar($this->client);
				$event_id = end(explode("/", $event_url));
				if($eventOld = $this->getEvent($this->client, $event_id))
				{
					//Set New Title
					if($title)
					{
						$eventOld->title = $gdataCal->newTitle($newTitle);
					}
					//Set New Timings
					if($startDate) 
					{
						$when = $gdataCal->newWhen();
						$when->startTime = "{$startDate}T{$startTime}:00.000{$tzOffset}";
						$when->endTime = "{$endDate}T{$endTime}:00.000{$tzOffset}";
						$eventOld->when = array($when);
					}
					//Set New Description
					if($desc)
					{
						$eventOld->content = $gdataCal->newContent($desc);
					}
					try 
					{
						$eventOld->save();
						return true;
					}
					catch (Zend_Gdata_App_Exception $e) {
						var_dump($e);
						return null;
					}
				}
			}
			catch(Exception $e)
			{
				flash_message('error', "Google Calendar - ".$e->getMessage());
			}
		}
		else
		{
			flash_message('error', "Google Calendar - Cannot create events without login authentication");
		}
	}
	
	function getEvent($client, $eventId)
	{
	  $gdataCal = new Zend_Gdata_Calendar($this->client);
	  $query = $gdataCal->newEventQuery();
	  $query->setUser('default');
	  $query->setVisibility('private');
	  $query->setProjection('full');
	  $query->setEvent($eventId);

	  try {
		$eventEntry = $gdataCal->getCalendarEventEntry($query);
		return $eventEntry;
	  } catch (Zend_Gdata_App_Exception $e) {
		var_dump($e);
		return null;
	  }
	}
}
?>
