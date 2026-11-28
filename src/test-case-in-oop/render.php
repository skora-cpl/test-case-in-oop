<?php
/**
 * @see This is my render file in OOP; block created using create-block;
 */

// CALL THE CLASS FILE FROM THE root of the plugin folder.

// require_once('../../MySpecialClass.php');

?>
<p <?php echo get_block_wrapper_attributes(); ?>>
	<?php esc_html_e( 'test case in OOP – hello from a dynamic block!', 'test-case-in-oop' ); ?>
	HERE'S another example of output and the text!
</p>

<section>
	<p> reminder, if i refresh, the time should be within a minute or two from the time on your operating system.</p>
	<?php
	// Prints something like: Monday 8th of August 2005 03:12:46 PM
	// echo date( 'l jS \of F Y h:i:s A' );

	$my_new_list_object = new \Cpl\TestCaseInOop\MySpecialClass();
	$my_new_list_object->display_time();

	?>
</section>

