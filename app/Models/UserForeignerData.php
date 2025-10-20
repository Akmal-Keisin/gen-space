<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserForeignerData extends Model
{
	use HasFactory;

	protected $table = 'user_foreigner_data';

	protected $fillable = [
		'user_id',
		'province_id',
		'regency_id',
		'region_id',
		'village_id',
		'group_id',
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}
}
