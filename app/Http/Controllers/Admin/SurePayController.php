<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller as Controller;
use GuzzleHttp\Client;
use Auth;

class SurePayController extends Controller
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

	public function index(Request $request)
	{
		if ($request->isMethod('post')) {
			$url = 'https://test-epayment.surepayinc.ph/api/authorized/agency/billing';
			$params = [
				'account_no' => '13123213',
				'amount_due' => '100',
				'branch_code' => 'AD',
				'customer_name' => 'TEST',
				'contact_no' => '09101100887',
				'email' => 'mis.siridion@lyr.com.ph',
				'due_date' => '1997-10-31 01:00:00',
				'cut_off' => '2020-10-31 01:00:00'
			];

			$data = json_encode($params);

			$client = new Client([
				'headers' => [
					'Content-Type' => 'application/json',
					'Accept' => 'application/json',
					'sp-client-id' => '91b57926-48fe-4071-965e-f10811d02441',
					'sp-client-secret' => 'kB1vxa5EFQLsJVEOcDG0BTbNoGNkS09vLMSIZwHX'
				], 'debug' => true
			]);
			$response = $client->post($url, ['body' => $data]);
			$StatusCode = $response->getStatusCode();
			$ReasonPhrase = $response->getReasonPhrase();
			return response()->json(['StatusCode' => $StatusCode, 'ReasonPhrase' => $ReasonPhrase]);
		} else {
			return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
		}
	} // (End Of) => public function index()

	public function GetBilling(Request $request)
	{
		if ($request->isMethod('post')) {
			$url = 'https://test-epayment.surepayinc.ph/api/authorized/agency/billing';
			$client = new Client([
				'headers' => [
					'sp-client-id' => '91b57926-48fe-4071-965e-f10811d02441',
					'sp-client-secret' => 'kB1vxa5EFQLsJVEOcDG0BTbNoGNkS09vLMSIZwHX'
				], 'debug' => false
			]);
			$response = $client->get(
				$url,
				['query' => [
					'page' => '1', 'limit' => '15', 'branch_code' => 'LT'
				]]
			);
			$responseBody = $response->getBody();
			return response()->json(['responseBody' => $response]);
		} else {
			return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
		}
	} // (End Of) => public function GetBilling()

	public function index_v1(Request $request)
	{
		if ($request->isMethod('post')) {
			$url = 'https://test-epayment.surepayinc.ph/api/authorized/agency/billing';
			$params = [
				'account_no' => '13123213',
				'amount_due' => '100',
				'branch_code' => 'AD',
				'customer_name' => 'TEST',
				'contact_no' => '09101100887',
				'email' => 'mis.siridion@lyr.com.ph',
				'due_date' => '1997-10-31 01:00:00',
				'cut_off' => '2020-10-31 01:00:00'
			];
			$data = json_encode($params);

			$client = new Client([
				'headers' => [
					'Content-Type' => 'application/json',
					'Accept' => 'application/json',
					'sp-client-id' => '91b57926-48fe-4071-965e-f10811d02441',
					'sp-client-secret' => 'kB1vxa5EFQLsJVEOcDG0BTbNoGNkS09vLMSIZwHX'
				]
			]);
			$response = $client->post($url, ['body' => $data]);

			return response()->json(['response' => $response]);
		} else {
			return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
		}
	} // (End Of) => public function index_v1()


} // (End Of) => class SurePayController extends Controller
