<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller as Controller;
use GuzzleHttp\Client;
use App\External\GraphQLApiURL as GraphQLApiURL;
use Auth;
use Faker\Factory as Faker;

class TestGraphQLController extends Controller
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

	public function index_query(Request $request)
	{
		// https://dev.to/jakedohm_34/how-to-make-a-graphql-query-or-mutation-in-php-with-guzzle-359o
		if ($request->isMethod('post')) {
			$graphqlEndpoint = GraphQLApiURL::get_url();

			// ******************************************************************************************
			// query Portal_V2_bu_list
			// ******************************************************************************************
			$client = new Client();
			$query = <<<GQL
			query {
				Portal_V2_bu_list{
					bu_code
					bu_code_alpha
					business_unit
				}
			}
			GQL;

			$response = $client->request('POST', $graphqlEndpoint, [
				'headers' => [
					//'sm-api-key' => $API_KEY,
					//'sm-api-secret' => $API_SECRET
					"Authorization" => "Bearer ". Auth::user()->sanctum_key_id ."|" . Auth::user()->sanctum_key_value
					
				],
				'json' => [
				  'query' => $query
				]
			]);

			$json = $response->getBody()->getContents();
			$body = json_decode($json);

			echo "Portal_V2_bu_list=>query.<br />";
			echo json_encode($body, JSON_PRETTY_PRINT);
			// ******************************************************************************************
			// (End Of) => query Portal_V2_bu_list
			// ******************************************************************************************

			// ******************************************************************************************
			// query userGetSidebar
			// ******************************************************************************************
			echo "<br /><br />userGetSidebar=>query.<br />";
			$client = new Client();
			$user_id =  Auth::user()->id;
			$query = <<<GQL
			query {
				userGetSidebar(id:"$user_id"){
					id
					empid
					json_menu
				}
			}
			GQL;

			$response = $client->request('POST', $graphqlEndpoint, [
				'headers' => [
					//'sm-api-key' => $API_KEY,
					//'sm-api-secret' => $API_SECRET
					"Authorization" => "Bearer ". Auth::user()->sanctum_key_id ."|" . Auth::user()->sanctum_key_value
					
				],
				'json' => [
				  'query' => $query
				]
			]);

			$json = $response->getBody()->getContents();
			$body = json_decode($json);
			echo json_encode($body, JSON_PRETTY_PRINT);
			// ******************************************************************************************
			// (End Of) => query userGetSidebar
			// ******************************************************************************************

		} else {
			return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
		}
	} // (End Of) => public function index_query()

	public function index_mutation(Request $request)
	{
		// https://dev.to/jakedohm_34/how-to-make-a-graphql-query-or-mutation-in-php-with-guzzle-359o
		if ($request->isMethod('post')) {
			$graphqlEndpoint = GraphQLApiURL::get_url();
			$client = new Client();
			
			$faker = Faker::create();

			$customer_name = $faker->name;
			$address = $faker->city;
			$city = $faker->city;
			$region = "X11";
			
			$query = <<<GQL
			mutation{
				HO_Archive_CreateCustomer(
					name: "$customer_name"
					address:"$address"
					city:"$city"
					region:"$region"
					postcode:"$faker->postcode"
					paymethod:"Cash"
				){
					id
					name
					address
				}
			}
			GQL;
			$response = $client->request('POST', $graphqlEndpoint, [
				'headers' => [
					//'sm-api-key' => $API_KEY,
					//'sm-api-secret' => $API_SECRET
					"Authorization" => "Bearer ". Auth::user()->sanctum_key_id ."|" . Auth::user()->sanctum_key_value
				],
				'json' => [
				  'query' => $query
				]
			]);

			$json = $response->getBody()->getContents();
			$body = json_decode($json);

			echo json_encode($body, JSON_PRETTY_PRINT);
		} else {
			return response()->json(['Level' => "Error", 'Message' => 'Bad Access!']);
		}
	} // (End Of) => public function index_mutation()


} // (End Of) => class TestGraphQLController extends Controller
