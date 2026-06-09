<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $datum
 * @property string $ort
 * @property string $beginn
 * @property string $ende
 * @property string $pause
 * @property string|null $taetigkeit
 * @property string|null $notiz
 * @property string $arbeitStunden
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Monat> $Monat
 * @property-read int|null $monat_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit whereArbeitStunden($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit whereBeginn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit whereDatum($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit whereEnde($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit whereNotiz($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit whereOrt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit wherePause($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit whereTaetigkeit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arbeitszeit whereUpdatedAt($value)
 */
	class Arbeitszeit extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $jahreStunden
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Monat> $Monaten
 * @property-read int|null $monaten_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jahr newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jahr newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jahr query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jahr whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jahr whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jahr whereJahreStunden($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jahr whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jahr whereUpdatedAt($value)
 */
	class Jahr extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $MonatStunde
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $monat_id
 * @property-read \App\Models\Arbeitszeit|null $arbeitszeiten
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jahr> $jahren
 * @property-read int|null $jahren_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Monat newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Monat newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Monat query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Monat whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Monat whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Monat whereMonatId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Monat whereMonatStunde($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Monat whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Monat whereUpdatedAt($value)
 */
	class Monat extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

