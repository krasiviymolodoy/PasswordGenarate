<?php 
interface PasswordInterface {
	public function generate(int $length,int $count, bool $lettersSmall = true, bool $lettersBig = true, bool $numbers = true, bool $symbols = true);
}

?>