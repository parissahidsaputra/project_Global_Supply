<?php

return [
    'title'             => 'Shipment Tracking',
    'subtitle'          => 'Real-time shipment status, ETA and logistics monitoring',

    // KPI cards
    'in_transit'        => 'In Transit',
    'delivered'         => 'Delivered',
    'delayed'           => 'Delayed',
    'planning'          => 'Planning',
    'cancelled'         => 'Cancelled',

    // Alert
    'delay_alert'       => 'Delay Alert:',
    'delay_message'     => ':count shipment(s) are currently delayed. Please review impacted routes and coordinate with logistics partners.',

    // Filters
    'search_shipment'   => 'Search Shipment',
    'search_placeholder'=> 'Code or cargo…',
    'status'            => 'Status',
    'all_statuses'      => 'All Statuses',
    'origin_country'    => 'Origin Country',
    'all_origins'       => 'All Origins',

    // Table
    'registry'          => 'Shipment Registry',
    'total_shipments'   => ':total total shipments',
    'code'              => 'Code',
    'origin'            => 'Origin',
    'destination'       => 'Destination',
    'cargo_type'        => 'Cargo Type',
    'departure'         => 'Departure',
    'est_arrival'       => 'Est. Arrival',

    // Planning form
    'planning_title'        => 'Shipment Planning',
    'planning_subtitle'     => 'Intelligent route analysis using live system data',
    'origin_country'        => 'Origin Country',
    'origin_port'           => 'Origin Port',
    'dest_country'          => 'Destination Country',
    'dest_port'             => 'Destination Port',
    'select_country'        => 'Select country…',
    'select_port'           => 'Select port…',
    'select_port_first'     => 'Select a country first',
    'cargo_weight'          => 'Estimated Cargo Weight (kg)',
    'departure_date'        => 'Expected Departure Date',
    'priority'              => 'Transport Priority',
    'priority_normal'       => 'Normal',
    'priority_high'         => 'High',
    'priority_urgent'       => 'Urgent',
    'notes'                 => 'Shipment Notes',
    'notes_placeholder'     => 'Optional remarks…',
    'generate_btn'          => 'Generate Shipment Plan',
    'generating'            => 'Analysing…',
    'planning_saved'        => 'New shipment created successfully —',

    // Planning result
    'result_title'          => 'Shipment Intelligence Summary',
    'shipment_route'        => 'Shipment Route',
    'est_distance'          => 'Estimated Distance',
    'est_transit'           => 'Estimated Transit Time',
    'avg_transit'           => 'Avg. Transit (historical)',
    'similar_shipments'     => 'Similar Routes on Record',
    'days'                  => 'days',
    'km'                    => 'km',
    'weather_origin'        => 'Weather — Origin',
    'weather_dest'          => 'Weather — Destination',
    'currency_info'         => 'Currency Information',
    'rate_vs_usd'           => 'Rate vs USD',
    'no_data'               => 'No data',
    'related_news'          => 'Latest Related News',
    'route_status'          => 'Recommended Route Status',
    'risk_factors'          => 'Risk Factors',
    'recommended_action'    => 'Recommended Action',
    'port_status_origin'    => 'Origin Port',
    'port_status_dest'      => 'Destination Port',

    // Route status labels
    'status_safe'       => 'Safe',
    'status_moderate'   => 'Moderate',
    'status_high_risk'  => 'High Risk',

    // Risk factor labels
    'rf_severe_weather_origin'  => 'Severe weather at origin',
    'rf_severe_weather_dest'    => 'Severe weather at destination',
    'rf_moderate_weather_origin'=> 'Adverse weather at origin',
    'rf_moderate_weather_dest'  => 'Adverse weather at destination',
    'rf_currency_volatility_origin' => 'High currency volatility at origin',
    'rf_currency_volatility_dest'   => 'High currency volatility at destination',
    'rf_currency_medium_origin' => 'Moderate exchange rate at origin',
    'rf_currency_medium_dest'   => 'Moderate exchange rate at destination',
    'rf_origin_port_inactive'   => 'Origin port offline / inactive',
    'rf_dest_port_inactive'     => 'Destination port offline / inactive',
    'rf_negative_news_high'     => 'Multiple negative news signals',
    'rf_negative_news_moderate' => 'Negative news detected',

    // Action labels
    'action_proceed'            => 'Proceed with shipment. Conditions are favourable.',
    'action_proceed_urgent'     => 'Proceed immediately. Route is clear — urgent priority confirmed.',
    'action_proceed_caution'    => 'Proceed with caution. Monitor conditions during transit.',
    'action_monitor_weather'    => 'Monitor weather closely. Consider delaying if conditions worsen.',
    'action_monitor_currency'   => 'Monitor exchange rates. Lock costs before departure if possible.',
    'action_monitor_news'       => 'Review latest news signals. Assess geopolitical exposure before departure.',
    'action_delay_severe_weather' => 'Delay departure. Severe weather detected on this route.',
    'action_alternative_port'   => 'Consider alternative port. One or more ports are currently inactive.',
    'action_hold_review'        => 'Hold shipment for review. Multiple high-risk factors detected.',
];
