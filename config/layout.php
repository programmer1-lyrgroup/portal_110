<?php

return [

    // Self
    'self' => [
        'layout' => 'default', // blank, default
        'rtl' => false, // true, false
    ],

    // Base Layout
    'js' => [
        'breakpoints' => [
            'sm' => 576,
            'md' => 768,
            'lg' => 992,
            'xl' => 1200,
            'xxl' => 1200
        ],
        'colors' => [
            'theme' => [
                'base' => [
                    'white' => '#ffffff',
                    'primary' => '#6993FF',
                    'secondary' => '#E5EAEE',
                    'success' => '#1BC5BD',
                    'info' => '#8950FC',
                    'warning' => '#FFA800',
                    'danger' => '#F64E60',
                    'light' => '#F3F6F9',
                    'dark' => '#212121'
                ],
                'light' => [
                    'white' => '#ffffff',
                    'primary' => '#E1E9FF',
                    'secondary' => '#ECF0F3',
                    'success' => '#C9F7F5',
                    'info' => '#EEE5FF',
                    'warning' => '#FFF4DE',
                    'danger' => '#FFE2E5',
                    'light' => '#F3F6F9',
                    'dark' => '#D6D6E0'
                ],
                'inverse' => [
                    'white' => '#ffffff',
                    'primary' => '#ffffff',
                    'secondary' => '#212121',
                    'success' => '#ffffff',
                    'info' => '#ffffff',
                    'warning' => '#ffffff',
                    'danger' => '#ffffff',
                    'light' => '#464E5F',
                    'dark' => '#ffffff'
                ]
            ],
            'gray' => [
                'gray-100' => '#F3F6F9',
                'gray-200' => '#ECF0F3',
                'gray-300' => '#E5EAEE',
                'gray-400' => '#D6D6E0',
                'gray-500' => '#B5B5C3',
                'gray-600' => '#80808F',
                'gray-700' => '#464E5F',
                'gray-800' => '#1B283F',
                'gray-900' => '#212121'
            ]
        ],
        'font-family' => 'Poppins'
    ],

    // Page loader
    'page-loader' => [
        'type' => 'spinner-message' // default, spinner-message, spinner-logo
    ],

    // Header
    'header' => [
        'self' => [
            'display' => true,
            'width' => 'fluid', // fixed, fluid
            'theme' => 'light', // light, dark
            'fixed' => [
                'desktop' => true,
                'mobile' => true
            ]
        ],

        'menu' => [
            'self' => [
                'display' => false,
                'layout'  => 'default', // tab, default
                'root-arrow' => false, // true, false
            ],

            'desktop' => [
                'arrow' => true,
                'toggle' => 'click',
                'submenu' => [
                    'theme' => 'light',
                    'arrow' => true,
                ]
            ],

            'mobile' => [
                'submenu' => [
                    'theme' => 'dark',
                    'accordion' => true,
                ],
            ],
        ]
    ],

    // Subheader
    'subheader' => [
        'display' => true,
        'displayDesc' => true,
        'layout' => 'subheader-v1',
        'fixed' => true,
        'width' => 'fluid', // fixed, fluid
        'clear' => false,
        'layouts' => [
            'subheader-v1' => 'Subheader v1',
            'subheader-v2' => 'Subheader v2',
            'subheader-v3' => 'Subheader v3',
            'subheader-v4' => 'Subheader v4',
        ],
        'style' => 'solid' // transparent, solid. can be transparent only if 'fixed' => false
    ],

    // Content
    'content' => [
        'width' => 'fixed', // fluid, fixed
        'extended' => false, // true, false
    ],

    // Brand
    'brand' => [
        'self' => [
            'theme' => 'dark' // light, dark
        ]
    ],

    // Aside
    'aside' => [
        'self' => [
            'theme' => 'dark', // light, dark
            'display' => true,
            'fixed' => true,
            'minimize' => [
                'toggle' => true, // allow toggle
                'default' => false, // default state
                'hoverable' => true //allow hover
            ]
        ],

        'menu' => [
            'dropdown' => false, // ok
            'scroll' => false, // ok
            'submenu' => [
                'accordion' => true, // true, false
                'dropdown' => [
                    'arrow' => true,
                    'hover-timeout' => 500 // in milliseconds
                ]
            ]
        ]
    ],

    // Footer
    'footer' => [
        'width' => 'fluid', // fluid, fixed
        'fixed' => true,
    ],

    // Extras
    'extras' => [

        // Search
        'search' => [
            'display' => false,
            'layout' => 'dropdown', // offcanvas, dropdown
            'offcanvas' => [
                'direction' => 'right'
            ],
        ],

        // Notifications
        'notifications' => [
            'display' => true,
            'layout' => 'dropdown', // offcanvas, dropdown
            'dropdown' => [
                'style' => 'dark' // light|dark
            ],
            'offcanvas' => [
                'direction' => 'right'
            ]
        ],

        // Quick Actions
        'quick-actions' => [
            'display' => false,
            'layout' => 'dropdown', // offcanvas, dropdown
            'dropdown' => [
                'style' => 'dark' // light|dark
            ],
            'offcanvas' => [
                'direction' => 'right'
            ]
        ],

        // User
        'user' => [
            'display' => true,
            'layout' => 'offcanvas', // offcanvas, dropdown
            'dropdown' => [
                'style' => 'dark' // light|dark
            ],
            'offcanvas' => [
                'direction' => 'right'
            ]
        ],

        // Languages
        'languages' => [
            'display' => false
        ],

        // Cart
        'cart' => [
            'display' => false,
            'dropdown' => [
                'style' => 'dark' // light|dark
            ]
        ],

        // Quick Panel
        'quick-panel' => [
            'display' => false,
            'offcanvas' => [
                'direction' => 'right'
            ]
        ],

        // Chat
        'chat' => [
            'display' => false,
        ],

        // Page Toolbar
        'toolbar' => [
            'display' => true
        ],

        // Scrolltop
        'scrolltop' => [
            'display' => true
        ]
    ],
	
    'resources' => [
        'favicon' => 'media/logos/favicon.ico',
        'fonts' => [
			'offline' => true,
            'google' => [
                'families' => [
                    'Poppins:300,400,500,600,700'
                ]
            ]
        ],
		
        'css' => [
            'plugins/global/plugins.bundle.css',
            'plugins/custom/prismjs/prismjs.bundle.css',
            'css/style.bundle.css',
        ],
		
		'css_vendor_jstree' => [
			'plugins/custom/jstree/jstree.bundle.css',
		],
		
		'css_vendor_datatables' => [
			'plugins/custom/datatables/datatables.bundle.css',
		],
		
        'css_end_portion' => [
			'custom/css/main_app.css',
        ],
		
        'js' => [
            'plugins/global/plugins.bundle.js',
            'plugins/custom/prismjs/prismjs.bundle.js',
            'js/scripts.bundle.js',
        ],
		
        'js_datatables' => [
			'plugins/custom/datatables/datatables.bundle.js',
        ],
		
        'js_jstree' => [
			'plugins/custom/jstree/jstree.bundle.js',
        ],
		
        'css_uppy' =>  'plugins/custom/uppy/uppy.bundle.css'
        ,
        
        'js_uppy' => 'plugins/custom/uppy/uppy.bundle.js'
        ,

        'js_end_portion' => [
			'plugins/custom/gasparesganga-jquery-loading-overlay/loadingoverlay.js',
			'plugins/custom/session-timeout/session-timeout.js',
			'custom/js/main_app.js',
        ],
		
		'lyr_bg' => [
			'media/bg/lyr/1a.jpg',
			'media/bg/lyr/2.jpg',
			'media/bg/lyr/3.jpg',
			'media/bg/lyr/4.jpg',
			'media/bg/lyr/5.jpg',
			'media/bg/lyr/6.jpg',
			'media/bg/lyr/7.jpg',
			'media/bg/lyr/8.jpg',
			'media/bg/lyr/9.jpg',
			'media/bg/lyr/10.jpg',
			'media/bg/lyr/11.jpg',
			'media/bg/lyr/12.jpg',
			'media/bg/lyr/13.jpg',
			'media/bg/lyr/14.jpg',
			'media/bg/lyr/15.jpg',
			'media/bg/lyr/16.jpg',
			'media/bg/lyr/17.jpg',
			'media/bg/lyr/18.jpg',
			'media/bg/lyr/19.jpg',
			'media/bg/lyr/20.jpg',
			'media/bg/lyr/21.jpg',
			'media/bg/lyr/22.jpg',
			'media/bg/lyr/23.jpg',
			'media/bg/lyr/24.jpg',
			'media/bg/lyr/25.jpg',
			'media/bg/lyr/26.jpg',
			'media/bg/lyr/27.jpg',
			'media/bg/lyr/28.jpg',
			'media/bg/lyr/29.jpg',
			'media/bg/lyr/30.jpg',
			'media/bg/lyr/31.jpg',
			'media/bg/lyr/32.jpg',
		],
		
    ],

];
