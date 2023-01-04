<?php

namespace App\Http\Controllers;

class DashBoardController extends Controller
{
	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth');
	}

	public function dashboard()
	{
		$page_title = 'Dashboard';
		$page_description = '';
		return view('dashboard', compact('page_title', 'page_description'));
	}
} // (End Of) => class DashBoardController extends Controller
