<?php

namespace Cpl\TestCaseInOop;

final class MySpecialClass {


    /**
	 * This function is not used at all for this example. 
	 * I just included a protected function in case it's helpful as a reference for you. 
	 * Don't let this confuse you. 
	 * 
	 * in this example function, maybe you need to get an API key for example
	 * 
	 * SPECIAL_URL could be defined elsewhere, maybe wp-config.php or somewhere else.
	 *
	 * @return string a url that's the value of the constant SPECIAL_URL
	 */
	protected function get_special_url(): string {
		return defined( 'SPECIAL_URL' ) ? constant( 'SPECIAL_URL' ) : '';
	}


	// returns an array, teh_request
	public function display_time() {

		$the_stored_time = date( 'l jS \of F Y h:i:s A' );

		echo $the_stored_time;
	}
}
