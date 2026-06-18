if(get_option('auto_receipt_numbering'))
		{
			$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) ORDER BY id DESC, date DESC, rn DESC LIMIT 1") + 1;
			$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
			$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			
			while($this->db->get_first("SELECT id FROM repayments WHERE receipt_number = '$receipt_number'"))
			{
				$number++;
				$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
				$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			}
			
			$this->set_input("receipt_number" , $receipt_number);
		}
