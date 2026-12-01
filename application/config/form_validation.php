<?php

$config = [
    'login_rules' =>[
                                [
                                'field' => 'username',
                                'label' => 'User Name',
                                'rules' => 'required|max_length[50]'
                                ],
                                [
                                'field' => 'password',
                                'label' => 'Password',
                                'rules' => 'required'
                                ]
                            ],
    'post_rules' =>[
                            [
                              'field' => 'title',
                              'label' => 'Title',  
                              'rules' => 'required|max_length[300]'
                            ],
                            [
                              'field' => 'text',
                              'label' => 'Article',  
                              'rules' => 'required'
                            ],
                            [
                              'field' => 'image',
                              'label' => 'Post Picture',  
                              'rules' => 'required'
                            ],
                            [
                              'field' => 'tag',
                              'label' => 'Min. 5 Tag',  
                              'rules' => 'required'
                            ],
                            [
                              'field' => 'cat',
                              'label' => 'Category',  
                              'rules' => 'required'
                            ],
                            [
                              'field' => 'seo',
                              'label' => 'Seo Url',  
                              'rules' => 'required'
                            ]
                         ],
    'product_rules' =>[
                            [
                              'field' => 'product_title',
                              'label' => 'Title',  
                              'rules' => 'required|max_length[400]'
                            ],
                            [
                              'field' => 'product_mrp',
                              'label' => 'MRP',  
                              'rules' => 'required|integer'
                            ],
                            [
                              'field' => 'image',
                              'label' => 'Post Picture',  
                              'rules' => 'required'
                            ],
                            [
                              'field' => 'tag',
                              'label' => 'Min. 5 Tag',  
                              'rules' => 'required'
                            ],
                            [
                              'field' => 'product_price',
                              'label' => 'Selling Price',  
                              'rules' => 'integer'
                            ],
                            [
                              'field' => 'brand',
                              'label' => 'Brand Name',  
                              'rules' => 'required'
                            ],
                            [
                              'field' => 'sort',
                              'label' => 'Sort Order',  
                              'rules' => 'required|integer'
                            ],
                            [
                                'field' => 'cat',
                                'label' => 'Category',
                                'rules' => 'required'
                             ],
                            [
                              'field' => 'product_seo',
                              'label' => 'Seo Url',  
                              'rules' => 'required'
                            ]
                         ],
    
    
              'signup' =>[
                             [
                                'field' => 'first',
                                'label' => 'First Name',
                                'rules' => 'required'
                             ],
                             [
                                'field' => 'last',
                                'label' => 'Last Name',
                                'rules' => 'required'
                             ],
                             [
                                'field' => 'mobile',
                                'label' => 'Mobile No',
                                'rules' => 'required|min_length[10]'
                             ],
                             [
                                'field' => 'email',
                                'label' => 'Email',
                                'rules' => 'required'
                             ],
                             [
                                'field' => 'address',
                                'label' => 'Address',
                                'rules' => 'required'
                            ],
                            [
                                'field' => 'state',
                                'label' => 'State',
                                'rules' => 'required'
                             ],
                             [
                                'field' => 'password',
                                'label' => 'Password',
                                'rules' => 'required|min_length[5]|matches[c_password]'
                            ],
                            [
                                'field' => 'c_password',
                                'label' => 'PasswordConfirmation',
                                'rules' => 'required'
                             ]
                        ],
            'search_rule' => [
                             [
                                'field' => 'find',
                                'label' => 'Search',
                                'rules' => 'required'
                             ]
                         ],
            'reset_rules' => [
                             [
                                'field' => 'email',
                                'label' => 'Email',
                                'rules' => 'required|trim|valid_email'
                             ]
                         ],
            'client_rules' =>[
                                [
                                'field' => 'image',
                                'label' => 'Image',
                                'rules' => 'required'
                                ],
                                [
                                'field' => 's_order',
                                'label' => 'Sort Order',
                                'rules' => 'required|integer'
                                ],
                                [
                                'field' => 'title',
                                'label' => 'Title',
                                'rules' => 'required'
                               ],
                                [
                                'field' => 'url',
                                'label' => 'Web Address',
                                'rules' => 'required'
                               ]
                             ],
    'achive_rules' =>[
                                [
                                'field' => 'slide',
                                'label' => 'Image',
                                'rules' => 'required'
                                ],
                                [
                                'field' => 'sortorder',
                                'label' => 'Sort Order',
                                'rules' => 'required|integer'
                                ],
                                [
                                'field' => 'title',
                                'label' => 'Title',
                                'rules' => 'required'
                               ]
                             ],
     'slider_rules' =>[
                                [
                                'field' => 'image',
                                'label' => 'Slider Image',
                                'rules' => 'required'
                                ],
                                [
                                'field' => 'sort',
                                'label' => 'Sort Order',
                                'rules' => 'required|integer'
                                ],
                                [
                                'field' => 'title',
                                'label' => 'Title',
                                'rules' => 'required'
                               ]
                             ]
    ];
    












