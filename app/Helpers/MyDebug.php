<?php

namespace App\Helpers;

class MyDebug
{
	public static function debug($variables)
	{
		$debugData = [];

		foreach ($variables as $key => $value) {
			$debugData[$key] = $value;
		}
		return response()->json($debugData);
	}
}
