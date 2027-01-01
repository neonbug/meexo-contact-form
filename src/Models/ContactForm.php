<?php namespace Neonbug\ContactForm\Models;

class ContactForm extends \Neonbug\Common\Models\BaseModel implements \Neonbug\Common\Traits\VersionTraitInterface {
	
	use \Neonbug\Common\Traits\VersionTrait;
	
	public function getRecepients()
	{
		$recepients = [];
		
		$arr = explode(',', $this->recepients);
		foreach ($arr as $item)
		{
			$recepients[] = trim($item);
		}
		
		return $recepients;
	}
	
}
