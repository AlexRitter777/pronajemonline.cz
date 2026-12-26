<?php

/*
 * Register routes for the application.
 *
 * Each route is defined by a regular expression pattern that the Router will match
 * against the URL. Routes can specify a controller, an action, a view and middleware.
 */


use app\Controllers\Ajax\FormValidatorController;
use app\Controllers\Ajax\MeterTypesOptionsListController;
use app\Controllers\Ajax\ServicesOptionsListController;
use app\Controllers\DashboardController;
use app\Controllers\LandlordsController;
use app\Controllers\LogoutController;
use app\Controllers\NewSettlementController;
use app\Controllers\PropertiesController;
use app\Controllers\SettingsController;
use app\Controllers\SettlementController;
use app\Controllers\SettlementCopyController;
use app\Controllers\SettlementPdfController;
use app\Controllers\AdminsController;
use app\Controllers\ElsuppliersController;
use app\Controllers\TenantsController;
use app\Controllers\UserController;
use app\Middleware\AjaxMiddleware;
use app\Middleware\Auth;
use app\Middleware\CsrfMiddleware;
use app\Middleware\Guest;
use app\Middleware\PostMiddleware;


//*** New routes ***//

//Dashboard
$router->add('dashboard', [
    'controller' => DashboardController::class,
    'action' => 'index',
    'view' => 'dashboard',
    'middleware' =>[ Auth::class ],
]);


// Settlements
$router->add('settlements', [
    'controller' => SettlementController::class,
    'action' => 'index',
    'view' => 'settlements/index',
    'middleware' =>[ Auth::class ],
]);

$router->add('settlements/new', [
    'controller' => NewSettlementController::class,
    'action' => 'index',
    'view' => 'new-settlement/index',
    'middleware' => [ Auth::class ],
]);

$router->add('settlements/(?P<id>\d+)/edit', [
    'controller' => SettlementController::class,
    'action' => 'edit',
    'view' => 'settlements/edit',
    'middleware' => [ Auth::class ],
]);

// Create form filled from a saved settlement, sent to settlements/store
$router->add('settlements/(?P<id>\d+)/copy', [
    'controller' => SettlementCopyController::class,
    'action' => 'create',
    'view' => 'settlements/create',
    'middleware' => [ Auth::class ],
]);

$router->add('settlements/(?P<id>\d+)/update', [
    'controller' => SettlementController::class,
    'action' => 'update',
    'view' => null,
    'middleware' => [ Auth::class, PostMiddleware::class, CsrfMiddleware::class ],
]);

$router->add('settlements/(?P<id>\d+)', [
    'controller' => SettlementController::class,
    'action' => 'show',
    'view' => 'settlements/show',
    'middleware' =>[ Auth::class ],
]);

// PDF of a settlement: shown in the browser, with ?download=1 sent as a file
$router->add('settlements/(?P<id>\d+)/pdf', [
    'controller' => SettlementPdfController::class,
    'action' => 'show',
    'view' => null,
    'middleware' => [ Auth::class ],
]);


$router->add('settlements/create', [
    'controller' => SettlementController::class,
    'action' => 'create',
    'view' => 'settlements/create',
    'middleware' => [ Auth::class ],
]);

$router->add('settlements/store', [
    'controller' => SettlementController::class,
    'action' => 'store',
    'view' => null,
    'middleware' => [ Auth::class, PostMiddleware::class, CsrfMiddleware::class ],
]);

$router->add('settlements/destroy', [
    'controller' => SettlementController::class,
    'action' => 'destroy',
    'view' => null,
    'middleware' => [ Auth::class, PostMiddleware::class, CsrfMiddleware::class ],
]);


// Start page: login form for guests, dashboard for logged-in users (see Guest middleware)
$router->add('', [
    'controller' => UserController::class,
    'action' => 'login',
    'view' => 'auth/login',
    'middleware' => [ Guest::class ],
]);

//Auth
$router->add('login', [
    'controller' => UserController::class,
    'action' => 'login',
    'view' => 'auth/login',
    'middleware' => [ Guest::class ],
]);


$router->add('reset-password', [
    'controller' => UserController::class,
    'action' => 'resetPassword',
    'view' => 'auth/reset-password',
    'middleware' => [ Guest::class ],

]);

$router->add('sendresetlink', [
    'controller' => UserController::class,
    'action' => 'sendPasswordResetLink',
    'view' => null,
    'middleware' => [ Guest::class ],

]);

$router->add('password-reset-auth', [
    'controller' => UserController::class,
    'action' => 'passwordResetLinkVerify',
    'view' => null,
    'middleware' => [ Guest::class ],

]);

$router->add('send-link-success', [
    'controller' => UserController::class,
    'action' => 'sentResetLinkSuccess',
    'view' => 'auth/send-link-success',
    'middleware' => [ Guest::class ],

]);

$router->add('new-password-form', [
    'controller' => UserController::class,
    'action' => 'passwordResetForm',
    'view' => 'auth/new-password-form',
    'middleware' => [ Guest::class ],

]);

$router->add('changepassword', [
    'controller' => UserController::class,
    'action' => 'changePassword',
    'view' => null,
    'middleware' => [ Guest::class ],
]);

$router->add('password-reset-result', [
    'controller' => UserController::class,
    'action' => 'passwordResetResult',
    'view' => 'auth/password-reset-result',
    'middleware' => [ Guest::class ],

]);

$router->add('authorization', [
    'controller' => UserController::class,
    'action' => 'authorize',
    'view' => null,
    'middleware' => [ Guest::class ],

]);

//Registration
//$router->add('registration', [
//    'controller' => UserController::class,
//    'action' => 'registration',
//    'view' => 'auth/registration',
//    'middleware' => [ Guest::class ],
//]);

//$router->add('register', [
//    'controller' => UserController::class,
//    'action' => 'register',
//    'view' => null,
//    'middleware' => [ Guest::class, PostMiddleware::class, CsrfMiddleware::class ],
//]);

//$router->add('activation-link-sent', [
//    'controller' => UserController::class,
//    'action' => 'activationLinkSent',
//    'view' => 'auth/activation-link-sent',
//    'middleware' => [ Guest::class ],
//]);

//$router->add('resend-activation-link', [
//    'controller' => UserController::class,
//    'action' => 'resendActivationLink',
//    'view' => null,
//    'middleware' => [ Guest::class, PostMiddleware::class ],
//]);

//$router->add('activate', [
//    'controller' => UserController::class,
//    'action' => 'activate',
//    'view' => null,
//    'middleware' => [ Guest::class ],
//]);

//$router->add('activation-result', [
//    'controller' => UserController::class,
//    'action' => 'activationResult',
//    'view' => 'auth/activation-result',
//    'middleware' => [ Guest::class ],
//]);

//Settings
$router->add('settings', [
    'controller' => SettingsController::class,
    'action' => 'index',
    'view' => 'settings/index',
    'middleware' => [ Auth::class ],
]);

$router->add('settings/update', [
    'controller' => SettingsController::class,
    'action' => 'update',
    'view' => null,
    'middleware' => [ Auth::class, PostMiddleware::class ],
]);

//Password change from the account settings
$router->add('user/change-password-ajax', [
    'controller' => UserController::class,
    'action' => 'changePasswordAjax',
    'view' => null,
    'middleware' => [ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],
]);

//Logout
// Without CSRF check: tokens expire in 10 minutes and logout must work on a page opened for longer
$router->add('logout', [
    'controller' => LogoutController::class,
    'action' => 'logout',
    'view' => null,
    'middleware' => [ PostMiddleware::class ],
]);


// Property

$router->add('properties', [
    'controller' => PropertiesController::class,
    'action' => 'index',
    'view' => 'properties/index',
    'middleware' =>[ Auth::class ],
]);

$router->add('properties/create', [
    'controller' => PropertiesController::class,
    'action' => 'create',
    'view' => 'properties/create',
    'middleware' =>[ Auth::class ],
]);

$router->add('properties/store', [
    'controller' => PropertiesController::class,
    'action' => 'store',
    'view' => null,
    'middleware' => [ Auth::class, PostMiddleware::class, CsrfMiddleware::class ],
]);

$router->add('properties/(?P<id>\d+)', [
    'controller' => PropertiesController::class,
    'action' => 'show',
    'view' => 'properties/show',
    'middleware' => [ Auth::class ],
]);

$router->add('properties/(?P<id>\d+)/edit', [
    'controller' => PropertiesController::class,
    'action' => 'edit',
    'view' => 'properties/edit',
    'middleware' => [ Auth::class ],
]);

$router->add('properties/(?P<id>\d+)/update', [
    'controller' => PropertiesController::class,
    'action' => 'update',
    'view' => null,
    'middleware' => [ Auth::class, PostMiddleware::class, CsrfMiddleware::class ],
]);

$router->add('properties/destroy', [
    'controller' => PropertiesController::class,
    'action' => 'destroy',
    'view' => null,
    'middleware' => [ Auth::class, PostMiddleware::class, CsrfMiddleware::class ],
]);

// Landlords

$router->add('landlords', [
    'controller' => LandlordsController::class,
    'action' => 'index',
    'view' => 'landlords/index',
    'middleware' =>[ Auth::class ],
]);

$router->add('landlords/(?P<id>\d+)', [
    'controller' => LandlordsController::class,
    'action' => 'show',
    'view' => 'landlords/show',
    'middleware' =>[ Auth::class ],
]);

$router->add('landlords/create', [
    'controller' => LandlordsController::class,
    'action' => 'create',
    'view' => 'landlords/create',
    'middleware' =>[ Auth::class ],
]);

$router->add('landlords/store', [
    'controller' => LandlordsController::class,
    'action' => 'store',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('landlords/(?P<id>\d+)/edit', [
    'controller' => LandlordsController::class,
    'action' => 'edit',
    'view' => 'landlords/edit',
    'middleware' =>[ Auth::class ],
]);

$router->add('landlords/(?P<id>\d+)/update', [
    'controller' => LandlordsController::class,
    'action' => 'update',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('landlords/destroy', [
    'controller' => LandlordsController::class,
    'action' => 'destroy',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);


// ------------------------  Ajax routes -------------------------------- //

// ----------- Properties --------- //

// Property list
$router->add('ajax/properties/get-list', [
        'controller' => \app\Controllers\Ajax\PropertiesController::class,
        'action' => 'getList',
        'view' => null,
        'middleware' =>[ Auth::class ],

    ]
);

// Store property
$router->add('ajax/properties/store', [
        'controller' => app\Controllers\Ajax\PropertiesController::class,
        'action' => 'store',
        'view' => null,
        'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],

    ]
);

// One property record
$router->add('ajax/properties/(?P<id>\d+)/get-one', [
        'controller' => \app\Controllers\Ajax\PropertiesController::class,
        'action' => 'getOneRecord',
        'view' => null,
        'middleware' =>[ Auth::class ],

    ]
);

// List of properties
$router->add('ajax/landlords/get-list', [
    'controller' => app\Controllers\Ajax\LandlordsController::class,
    'action' => 'getList',
    'view' => null,
    'middleware' =>[ Auth::class ],

    ]
);


// --------------- Landlords --------------- //

// One landlord record
$router->add('ajax/landlords/(?P<id>\d+)/get-one', [
        'controller' => app\Controllers\Ajax\LandlordsController::class,
        'action' => 'getOneRecord',
        'view' => null,
        'middleware' =>[ Auth::class ],

    ]
);

// Store landlord
$router->add('ajax/landlords/store', [
        'controller' => app\Controllers\Ajax\LandlordsController::class,
        'action' => 'store',
        'view' => null,
        'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],

    ]
);

// List of landlords
$router->add('ajax/tenants/get-list', [
    'controller' => app\Controllers\Ajax\TenantsController::class,
    'action' => 'getList',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);


// --------------- Tenants --------------- //


// One tenant
$router->add('ajax/tenants/(?P<id>\d+)/get-one', [
    'controller' => app\Controllers\Ajax\TenantsController::class,
    'action' => 'getOneRecord',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

// List of tenants
$router->add('ajax/admins/get-list', [
    'controller' => app\Controllers\Ajax\AdminsController::class,
    'action' => 'getList',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

// Store tenant
$router->add('ajax/tenants/store', [
        'controller' => app\Controllers\Ajax\TenantsController::class,
        'action' => 'store',
        'view' => null,
        'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],

    ]
);



// --------------- Admins --------------- //


// One admin
$router->add('ajax/admins/(?P<id>\d+)/get-one', [
    'controller' => app\Controllers\Ajax\AdminsController::class,
    'action' => 'getOneRecord',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

// Store admin
$router->add('ajax/admins/store', [
        'controller' => app\Controllers\Ajax\AdminsController::class,
        'action' => 'store',
        'view' => null,
        'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],

    ]
);




$router->add('ajax/elsuppliers/get-list', [
    'controller' => app\Controllers\Ajax\ElsuppliersController::class,
    'action' => 'getList',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/elsuppliers/(?P<id>\d+)/get-one', [
    'controller' => app\Controllers\Ajax\ElsuppliersController::class,
    'action' => 'getOneRecord',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/elsuppliers/store', [
    'controller' => app\Controllers\Ajax\ElsuppliersController::class,
    'action' => 'store',
    'view' => null,
    'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],
]);

$router->add('ajax/validate/(?P<form>[a-z0-9_-]+)', [
    'controller' => app\Controllers\Ajax\ValidatorController::class,
    'action' => 'validate',
    'view' => null,
    'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],
]);


$router->add('ajax/settlements/get-years-list', [
    'controller' =>  app\Controllers\Ajax\SettlementYearsController::class,
    'action' => 'getList',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/settlements/get-services-list', [
    'controller' =>  app\Controllers\Ajax\ServicesListController::class,
    'action' => 'getServicesList',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/settlements/get-services-options-list', [
    'controller' =>  ServicesOptionsListController::class,
    'action' => 'getServicesOptionsList',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/settlements/get-meter-types', [
    'controller' =>  app\Controllers\Ajax\MeterTypesController::class,
    'action' => 'getMeterTypes',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/settlements/get-meter-types-options', [
    'controller' =>  MeterTypesOptionsListController::class,
    'action' => 'getMeterTypesOptionsList',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/settlements/get-meter-sources', [
    'controller' =>  app\Controllers\Ajax\MeterReadingSourceController::class,
    'action' => 'getMeterTypes',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/validation/services', [
    'controller' => FormValidatorController::class,
    'action' => 'servicesValidationAction',
    'view' => null,
    'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ]
]);

$router->add('ajax/settlements/get-deposit-items', [
    'controller' => app\Controllers\Ajax\DepositListsController::class,
    'action' => 'getItems',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/settlements/get-rent-finish-reasons', [
    'controller' => app\Controllers\Ajax\DepositListsController::class,
    'action' => 'getRentFinishReasons',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/validation/deposit', [
    'controller' => FormValidatorController::class,
    'action' => 'depositvalidationAction',
    'view' => null,
    'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ]
]);

$router->add('ajax/validation/total', [
    'controller' => FormValidatorController::class,
    'action' => 'totalvalidationAction',
    'view' => null,
    'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ]
]);

$router->add('ajax/settlements/get-calculation-types', [
    'controller' => app\Controllers\Ajax\CalculationTypesController::class,
    'action' => 'getTypes',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('ajax/validation/universal', [
    'controller' => FormValidatorController::class,
    'action' => 'universalvalidationAction',
    'view' => null,
    'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ]
]);

$router->add('ajax/validation/electro', [
    'controller' => FormValidatorController::class,
    'action' => 'electrovalidationAction',
    'view' => null,
    'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ]
]);

$router->add('ajax/validation/easyservices', [
    'controller' => FormValidatorController::class,
    'action' => 'easyservicesvalidationAction',
    'view' => null,
    'middleware' =>[ Auth::class, AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ]
]);



//Tenants

$router->add('tenants', [
    'controller' => TenantsController::class,
    'action' => 'index',
    'view' => 'tenants/index',
    'middleware' =>[ Auth::class ],
]);

$router->add('tenants/(?P<id>\d+)', [
    'controller' => TenantsController::class,
    'action' => 'show',
    'view' => 'tenants/show',
    'middleware' =>[ Auth::class ],
]);

$router->add('tenants/create', [
    'controller' => TenantsController::class,
    'action' => 'create',
    'view' => 'tenants/create',
    'middleware' =>[ Auth::class ],
]);

$router->add('tenants/store', [
    'controller' => TenantsController::class,
    'action' => 'store',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('tenants/(?P<id>\d+)/edit', [
    'controller' => TenantsController::class,
    'action' => 'edit',
    'view' => 'tenants/edit',
    'middleware' =>[ Auth::class ],
]);

$router->add('tenants/(?P<id>\d+)/update', [
    'controller' => TenantsController::class,
    'action' => 'update',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('tenants/destroy', [
    'controller' => TenantsController::class,
    'action' => 'destroy',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

//Admins

$router->add('admins', [
    'controller' => AdminsController::class,
    'action' => 'index',
    'view' => 'admins/index',
    'middleware' =>[ Auth::class ],
]);

$router->add('admins/get-admin-list', [
    'controller' => AdminsController::class,
    'action' => 'getAdminList',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('admins/(?P<id>\d+)', [
    'controller' => AdminsController::class,
    'action' => 'show',
    'view' => 'admins/show',
    'middleware' =>[ Auth::class ],
]);

$router->add('admins/create', [
    'controller' => AdminsController::class,
    'action' => 'create',
    'view' => 'admins/create',
    'middleware' =>[ Auth::class ],
]);

$router->add('admins/store', [
    'controller' => AdminsController::class,
    'action' => 'store',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('admins/save-modal', [
    'controller' => AdminsController::class,
    'action' => 'saveModal',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('admins/(?P<id>\d+)/edit', [
    'controller' => AdminsController::class,
    'action' => 'edit',
    'view' => 'admins/edit',
    'middleware' =>[ Auth::class ],
]);

$router->add('admins/(?P<id>\d+)/update', [
    'controller' => AdminsController::class,
    'action' => 'update',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('admins/destroy', [
    'controller' => AdminsController::class,
    'action' => 'destroy',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

//Elsuppliers

$router->add('elsuppliers', [
    'controller' => ElsuppliersController::class,
    'action' => 'index',
    'view' => 'elsuppliers/index',
    'middleware' =>[ Auth::class ],
]);

$router->add('elsuppliers/get-elsupplier-list', [
    'controller' => ElsuppliersController::class,
    'action' => 'getElsupplierList',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('elsuppliers/(?P<id>\d+)', [
    'controller' => ElsuppliersController::class,
    'action' => 'show',
    'view' => 'elsuppliers/show',
    'middleware' =>[ Auth::class ],
]);

$router->add('elsuppliers/create', [
    'controller' => ElsuppliersController::class,
    'action' => 'create',
    'view' => 'elsuppliers/create',
    'middleware' =>[ Auth::class ],
]);

$router->add('elsuppliers/store', [
    'controller' => ElsuppliersController::class,
    'action' => 'store',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('elsuppliers/(?P<id>\d+)/edit', [
    'controller' => ElsuppliersController::class,
    'action' => 'edit',
    'view' => 'elsuppliers/edit',
    'middleware' =>[ Auth::class ],
]);

$router->add('elsuppliers/(?P<id>\d+)/update', [
    'controller' => ElsuppliersController::class,
    'action' => 'update',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);

$router->add('elsuppliers/destroy', [
    'controller' => ElsuppliersController::class,
    'action' => 'destroy',
    'view' => null,
    'middleware' =>[ Auth::class ],
]);



// Ajax validation

//Login form validation
$router->add('ajax/validation/authorization', [
    'controller' => FormValidatorController::class,
    'action' => 'validateAuthorizationForm',
    'view' => null,
    'middleware' =>[ AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],
]);

//Registration form validation
$router->add('ajax/validation/register', [
    'controller' => FormValidatorController::class,
    'action' => 'validateRegistrationForm',
    'view' => null,
    'middleware' =>[ AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],
]);

//Reset password form validation
$router->add('ajax/validation/sendresetlink', [
    'controller' => FormValidatorController::class,
    'action' => 'validateResetPasswordForm',
    'view' => null,
    'middleware' =>[ AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],
]);

//New password form validation
$router->add('ajax/validation/changepassword', [
    'controller' => FormValidatorController::class,
    'action' => 'validateChangePasswordForm',
    'view' => null,
    'middleware' =>[ AjaxMiddleware::class, PostMiddleware::class, CsrfMiddleware::class ],
]);
