<?php

return [
    'title'             => 'Pelacakan Pengiriman',
    'subtitle'          => 'Status pengiriman real-time, ETA dan pemantauan logistik',

    // KPI cards
    'in_transit'        => 'Dalam Transit',
    'delivered'         => 'Terkirim',
    'delayed'           => 'Tertunda',
    'planning'          => 'Perencanaan',
    'cancelled'         => 'Dibatalkan',

    // Alert
    'delay_alert'       => 'Peringatan Keterlambatan:',
    'delay_message'     => ':count pengiriman saat ini tertunda. Tinjau rute yang terdampak dan koordinasikan dengan mitra logistik.',

    // Filters
    'search_shipment'   => 'Cari Pengiriman',
    'search_placeholder'=> 'Kode atau kargo…',
    'status'            => 'Status',
    'all_statuses'      => 'Semua Status',
    'origin_country'    => 'Negara Asal',
    'all_origins'       => 'Semua Asal',

    // Table
    'registry'          => 'Registri Pengiriman',
    'total_shipments'   => 'Total :total pengiriman',
    'code'              => 'Kode',
    'origin'            => 'Asal',
    'destination'       => 'Tujuan',
    'cargo_type'        => 'Jenis Kargo',
    'departure'         => 'Keberangkatan',
    'est_arrival'       => 'Estimasi Tiba',

    // Planning form
    'planning_title'        => 'Perencanaan Pengiriman',
    'planning_subtitle'     => 'Analisis rute cerdas menggunakan data sistem secara langsung',
    'origin_country'        => 'Negara Asal',
    'origin_port'           => 'Pelabuhan Asal',
    'dest_country'          => 'Negara Tujuan',
    'dest_port'             => 'Pelabuhan Tujuan',
    'select_country'        => 'Pilih negara…',
    'select_port'           => 'Pilih pelabuhan…',
    'select_port_first'     => 'Pilih negara terlebih dahulu',
    'cargo_weight'          => 'Estimasi Berat Kargo (kg)',
    'departure_date'        => 'Tanggal Keberangkatan',
    'priority'              => 'Prioritas Transportasi',
    'priority_normal'       => 'Normal',
    'priority_high'         => 'Tinggi',
    'priority_urgent'       => 'Mendesak',
    'notes'                 => 'Catatan Pengiriman',
    'notes_placeholder'     => 'Catatan opsional…',
    'generate_btn'          => 'Buat Rencana Pengiriman',
    'generating'            => 'Menganalisis…',
    'planning_saved'        => 'Pengiriman baru berhasil dibuat —',

    // Planning result
    'result_title'          => 'Ringkasan Intelijen Pengiriman',
    'shipment_route'        => 'Rute Pengiriman',
    'est_distance'          => 'Jarak Estimasi',
    'est_transit'           => 'Waktu Transit Estimasi',
    'avg_transit'           => 'Rata-rata Transit (historis)',
    'similar_shipments'     => 'Rute Serupa Tercatat',
    'days'                  => 'hari',
    'km'                    => 'km',
    'weather_origin'        => 'Cuaca — Asal',
    'weather_dest'          => 'Cuaca — Tujuan',
    'currency_info'         => 'Informasi Mata Uang',
    'rate_vs_usd'           => 'Nilai vs USD',
    'no_data'               => 'Tidak ada data',
    'related_news'          => 'Berita Terkait Terbaru',
    'route_status'          => 'Status Rute yang Direkomendasikan',
    'risk_factors'          => 'Faktor Risiko',
    'recommended_action'    => 'Tindakan yang Direkomendasikan',
    'port_status_origin'    => 'Pelabuhan Asal',
    'port_status_dest'      => 'Pelabuhan Tujuan',

    // Route status labels
    'status_safe'       => 'Aman',
    'status_moderate'   => 'Sedang',
    'status_high_risk'  => 'Risiko Tinggi',

    // Risk factor labels
    'rf_severe_weather_origin'      => 'Cuaca ekstrem di asal',
    'rf_severe_weather_dest'        => 'Cuaca ekstrem di tujuan',
    'rf_moderate_weather_origin'    => 'Cuaca buruk di asal',
    'rf_moderate_weather_dest'      => 'Cuaca buruk di tujuan',
    'rf_currency_volatility_origin' => 'Volatilitas mata uang tinggi di asal',
    'rf_currency_volatility_dest'   => 'Volatilitas mata uang tinggi di tujuan',
    'rf_currency_medium_origin'     => 'Nilai tukar sedang di asal',
    'rf_currency_medium_dest'       => 'Nilai tukar sedang di tujuan',
    'rf_origin_port_inactive'       => 'Pelabuhan asal tidak aktif',
    'rf_dest_port_inactive'         => 'Pelabuhan tujuan tidak aktif',
    'rf_negative_news_high'         => 'Beberapa sinyal berita negatif',
    'rf_negative_news_moderate'     => 'Berita negatif terdeteksi',

    // Action labels
    'action_proceed'              => 'Lanjutkan pengiriman. Kondisi menguntungkan.',
    'action_proceed_urgent'       => 'Lanjutkan segera. Rute aman — prioritas mendesak dikonfirmasi.',
    'action_proceed_caution'      => 'Lanjutkan dengan hati-hati. Pantau kondisi selama transit.',
    'action_monitor_weather'      => 'Pantau cuaca dengan seksama. Pertimbangkan penundaan jika kondisi memburuk.',
    'action_monitor_currency'     => 'Pantau nilai tukar. Kunci biaya sebelum keberangkatan jika memungkinkan.',
    'action_monitor_news'         => 'Tinjau sinyal berita terbaru. Nilai paparan geopolitik sebelum keberangkatan.',
    'action_delay_severe_weather' => 'Tunda keberangkatan. Cuaca ekstrem terdeteksi di rute ini.',
    'action_alternative_port'     => 'Pertimbangkan pelabuhan alternatif. Satu atau lebih pelabuhan tidak aktif.',
    'action_hold_review'          => 'Tahan pengiriman untuk ditinjau. Beberapa faktor risiko tinggi terdeteksi.',
];
