<?php
namespace App\Models\Session;
use Illuminate\Database\Eloquent\Model;
use Session;
use Auth;
use DB;
class Online extends Model {
  /**
     * {@inheritDoc}
     */
  public $table = 'sessions';

  /**
     * {@inheritDoc}
     */
  public $timestamps = false;


  /**
     * Returns all the guest users.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeGuests($query)
    {
        return $query->whereNull('user_id');
    }

  /**
     * Updates the session of the current user.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUpdateCurrent($query)
    {
		return $query
			->where('id', Session::getId())->update(array(
			'user_id' => !empty(Auth::user()) ? Auth::user()->id : null
		));
    }
	
	public function scopeExpireUserSession($query)
    {
		return $query
			->where('user_id', !empty(Auth::user()) ? Auth::user()->id : -1000001) 
			->where('id', '<>', Session::getId()) 
			->update(array(
					'expired' => "1"
				)
			);
    }
	
	public function scopeLockedUserSession($query)
    {
		return $query
			->where('user_id', !empty(Auth::user()) ? Auth::user()->id : -1000001) 
			->where('id', Session::getId()) 
			->update(array(
					'locked' => "1"
				)
			);
    }
	
	public function scopeIsUserSessionLocked(){
		$retVal="UnLocked";
		if(DB::table('sessions')
				->where('user_id', Auth::user()->id ) 
				->where('id', Session::getId()) 
				->where('locked', "1")
				->count()> 0)
		{
			$retVal="Locked";
		}
		return $retVal;
	}
	
	public function scopeIsUserSessionExpired(){
		$retVal="Expired";
		if(DB::table('sessions')
				->where('user_id', Auth::user()->id ) 
				->where('id', Session::getId()) 
				->where('expired', "0")
				->count()> 0)
		{
			$retVal="NotExpired";
		}
		return $retVal;
	}
	
    public function scopeNewUserLogin($query)
    {    
		return $query
		->where('id','<>',  Session::getId()) 
		->where('expired', "0")
		->where('user_id', Auth::user()->id )
		->where('last_update','>=', "(CURRENT_TIMESTAMP - INTERVAL 5 minute)" );
    }
	
}