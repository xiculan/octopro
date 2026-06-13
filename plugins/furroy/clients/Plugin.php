<?php namespace Furroy\Clients;

use Backend;
use System\Classes\PluginBase;

/**
 * Plugin class
 */
class Plugin extends PluginBase
{
    public function registerNavigation()
    {
        return [
            'clients' => [
                'label'       => 'Clients',
                'url'         => Backend::url('furroy/clients/clients'),
                'icon'        => 'icon-users',
                'permissions' => ['furroy.clients.access_clients'],
                'order'       => 50,
            ],
    
            'encarregs' => [
                'label'       => 'Encarregs',
                'url'         => Backend::url('furroy/clients/encarregs'),
                'icon'        => 'icon-briefcase',
                'permissions' => ['furroy.clients.access_encarrecs'],
                'order'       => 60,
            ],
    
            'mostrarbiografia' => [
                'label'       => 'Mostrar Biografía',
                'url'         => Backend::url('furroy/clients/perfil'),
                'icon'        => 'icon-user',
                'permissions' => ['furroy.clients.access_mostrarbiografia'],
                'order'       => 900,
            ],
    
            'editarbiografia' => [
                'label'       => 'Editar Biografía',
                'url'         => Backend::url('backend/users/myaccount'),
                'icon'        => 'icon-edit',
                'permissions' => ['furroy.clients.access_editarbiografia'],
                'order'       => 910,
            ],
        ];
    }

    /**
     * register method, called when the plugin is first registered.
     */
    public function register()
    {
    }

    /**
     * boot method, called right before the request route.
     */
    public function boot()
    {
    }

    /**
     * registerComponents used by the frontend.
     */
    public function registerComponents()
    {
    }

    /**
     * registerSettings used by the backend.
     */
    public function registerSettings()
    {
    }
}
