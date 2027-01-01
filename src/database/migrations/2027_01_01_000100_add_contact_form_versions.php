<?php

use Illuminate\Database\Migrations\Migration;

class AddContactFormVersions extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		App::make('\Neonbug\Common\Helpers\MigrationHelper')->addVersionColumns('contact_form');
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		App::make('\Neonbug\Common\Helpers\MigrationHelper')->removeVersionColumns('contact_form', 'id_contact_form');
	}

}
