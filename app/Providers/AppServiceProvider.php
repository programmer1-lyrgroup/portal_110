<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Response;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
      //
  }

  /**
   * Bootstrap any application services.
   *
   * @return void
   */
  public function boot()
  {
    Response::macro('success', function ($data, $message = 'Success!') {
      return response()->json([
          'success' => true,
          'data' => $data,
          'message' => $message
      ]);
    });

    Response::macro('str_success', function ($data, $message = 'Success!') {
      return response()->json([
        'success' => true,
        'data' => json_encode($data),
        'message' => $message
      ]);
    });

    Response::macro('error', function ($message) {
      return response()->json([
          'success' => false,
          'message' => $message,
      ]);
    });

    Response::macro('errorStatusCodeIn', function ($message, $status_code) {
      return response()->json([
          'success' => false,
          'message' => $message,
          'status' => $status_code
      ]);
    });

    Response::macro('errorStatusCodeOut', function ($message, $status_code) {
      return response()->json([
          'success' => false,
          'message' => $message
      ], $status_code);
    });
  }
}
