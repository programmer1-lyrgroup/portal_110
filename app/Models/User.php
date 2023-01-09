<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use RTippin\Messenger\Contracts\MessengerProvider;
use RTippin\Messenger\Traits\Messageable;

use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MessengerProvider
{
    use HasFactory, Notifiable;
    use Messageable; //Default trait to satisfy MessengerProvider interface

    use HasApiTokens;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
		    'username',
        'email',
        'password',
        'sanctum_key_value',
        'sanctum_key_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // RTippin=>MessengerProvider
    public static function getProviderSettings(): array
    {
        return [
            'alias' => 'user',
            'searchable' => true,
            'friendable' => true,
            'devices' => true,
            'default_avatar' => public_path('vendor/messenger/images/users.png'),
            'cant_message_first' => [],
            'cant_search' => [],
            'cant_friend' => [],
        ];
    }

    // RTippin=>MessengerProvider
    public static function getProviderSearchableBuilder(Builder $query,
                                                        string $search,
                                                        array $searchItems)
    {
        $query
        ->where('status','A')
        ->where(function (Builder $query) use ($searchItems,$search) {
            foreach ($searchItems as $item) {
                $query->orWhere('name', 'LIKE', "%{$item}%");
            }

            $query->orWhere('username', 'LIKE', "%{$search}%");
        });
        
        //Storage::disk('portal_storage')->put('file.txt',  $query->toSql());
    }
    
    // RTippin=>MessengerProvider
    /**
     * The column name your providers avatar is stored in the database as.
     *
     * @return string
     */
    public function getProviderAvatarColumn(): string
    {
        return 'avatar';
    }
    
    // RTippin=>MessengerProvider
    public function getProviderName(): string
    {
        return strip_tags(ucwords($this->name));
    }

}
