<?php

declare(strict_types=1);

// Eklenti
$l['relator_title'] = 'Relator';
$l['relator_description'] = 'Mesajlardaki, imzalardaki, özel mesajlardaki ve duyurulardaki dış bağlantılara <code>rel="nofollow ugc noopener external"</code> ekler; böylece forumunuz üçüncü taraf sitelere sıralama değeri aktarmaz.';

// Mesajlar
$l['relator_php_version_invalid'] = 'Relator, PHP {2} veya daha yeni bir sürüm gerektirir; bu sunucuda PHP {1} çalışıyor. PHP güncellenene kadar bağlantılar değiştirilmez.';
$l['relator_dom_missing'] = 'Relator, bu sunucuda etkin olmayan PHP <code>dom</code> eklentisini gerektirir.';
$l['relator_directory_not_found'] = '{1} eklenti dosyaları klasörü (<code>{2}</code>) bulunamadı. "upload" klasöründeki tüm dosyaları yükleyin.';

// Bağış
$l['relator_donation'] = '<b>Bağış:</b> Yeni eklenti ve temaları {1} veya {2} üzerinden destekleyin';
$l['relator_donation_close'] = 'Bağış mesajını kapat';
$l['relator_donation_closed'] = 'Bağış mesajı kapatıldı.';

// Ayarlar
$l['relator_group_title'] = 'Relator';
$l['relator_group_description'] = 'Dış bağlantılara eklenen rel değerleri ve dış bağlantı sayılmayan alan adları.';

$l['relator_setting_status_title'] = 'Etkin';
$l['relator_setting_status_description'] = 'İşlenen mesajlardaki dış bağlantılara aşağıdaki rel değerlerini ekle.';

$l['relator_setting_rel_title'] = 'Rel değerleri';
$l['relator_setting_rel_description'] = 'Boşlukla ayırın. Bağlantıda zaten olan değerler korunur. Varsayılan: <code>nofollow ugc noopener external</code>.';

$l['relator_setting_trusted_domains_title'] = 'Güvenilir alan adları';
$l['relator_setting_trusted_domains_description'] = 'Her satıra bir alan adı, örneğin <code>example.com</code>. Bu alan adlarına ve alt alan adlarına giden bağlantılar değiştirilmez. Forumunuzun kendi alan adı (Forum URL ve Ana Sayfa URL) her zaman güvenilirdir.';

$l['relator_setting_new_tab_title'] = 'Yeni sekmede aç';
$l['relator_setting_new_tab_description'] = 'Dış bağlantıları yeni sekmede aç (<code>target="_blank"</code>).';
