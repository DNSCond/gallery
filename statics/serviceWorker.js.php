<?php header('cache-control: public, max-age=0');
header('content-type: text/javascript');
header('Service-Worker-Allowed: /') ?>
export {};
self.addEventListener("install", event => {
    console.log('sw installed', event);
    //event.waitUntil(caches.open("v1").then(cache => cache.addAll([
    //            "./",
    //        ]),
    //    ),
    //);
});

self.addEventListener("fetch", async event => {
    const url = new URL(event.request.url), {pathname} = url;

    if (pathname.startsWith('/gallery/imgdata/')) {
        event.respondWith(fetch('/dollmaker3/img/v2u.__111f_4_Yz_ueH8_31YAP-ZRIH_mUSB_wDx_f99WAD_IBQA_wAAAAQAA7sLAC4jAI0TAA', event.request));
    }
});
