<?php namespace Furroy\Clients\Models;

use Model;
use Carbon\Carbon;

class Encarreg extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'furroy_clients_encarregs';

    public $rules = [];

    public $belongsTo = [
        'client' => ['Furroy\Clients\Models\Client', 'foreignKey' => 'id_client']
    ];

    public $data_auto = false;

    public function getClientIdOptions()
    {
        return \Furroy\Clients\Models\Client::pluck('nom', 'id');
    }

    public function afterFetch()
    {
        if ($this->id_client) {
            $this->client = \Furroy\Clients\Models\Client::find($this->id_client);
        }
    }

    public function beforeRender()
    {
        if ($this->id_client) {
            $this->client = \Furroy\Clients\Models\Client::find($this->id_client);
        }
    }

    public function beforeSave()
    {
        // 🔥 aquí matamos el problema
        if (isset($this->client_id)) {
            unset($this->client_id);
        }

        if ($this->data_auto) {
            $this->data = Carbon::now('Europe/Madrid');
        }
    }

    public function beforeValidate()
    {
        if ($this->id_client) {
            $client = \Furroy\Clients\Models\Client::find($this->id_client);
            if ($client) {
                $this->nom_client = $client->nom;
            }
        }
    }
}
