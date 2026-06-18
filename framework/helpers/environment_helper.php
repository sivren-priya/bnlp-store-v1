<?php

/**
	@brief
	If current environment is production ...
*/
function in_production()
{
	if(ENVIRONMENT == 'production')
	{
		return true;
	}
	
	return false;
}