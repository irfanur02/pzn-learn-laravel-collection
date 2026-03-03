<?php

namespace App\Data;

class Person
{

	public string $name;

	public function __contruct($name):string
	{
		$this->name = $name;
	}

}