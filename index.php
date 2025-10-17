<?php
// === Registro de acessos ===

// Define o fuso horário para o horário de Brasília
date_default_timezone_set('America/Sao_Paulo');

// Caminho do arquivo onde os acessos serão guardados
$file = 'acessos.txt';

// Cria o registro do novo acesso
$novoAcesso = [
    "pagina" => "inicial.php",
    "ip" => $_SERVER['REMOTE_ADDR'],
    "data" => date("Y-m-d H:i:s") // Agora no horário de Brasília
];

// Lê o conteúdo atual (se o arquivo já existir)
$dados = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// Adiciona o novo acesso
$dados[] = $novoAcesso;

// Salva novamente no arquivo (em formato JSON legível)
file_put_contents($file, json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Conta o número total de acessos
$total = count($dados);
?>

<html lang="pt-BR">
 <head>
  <link href="https://cdn-prod.securiti.ai/consent/cookie-consent-latest.css" rel="stylesheet"/>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/1410cc29-027d-482c-9cb3-6feba5a84379___7e01d429128b74e3acd0c866cdfbc0cf.png?quality=8" rel="preload"/>
  <link as="image" href="https://statics.cloud.carrefour.com.br/nav/assets/carina-chat-CkJ_wzvl.png" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/1bd6e0e1-589a-464c-ae5a-6d7338ba8a11___172a42e72a11a69986c163db638da364.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/0590601c-3995-4177-965a-60af64e4527b___d75c2d1e21210c45879cb2c0a7ad4490.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ea1a6930-fd06-47eb-9476-d657de035975___38b5f7f20298384b7e31929c4e9dcbd6.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/a444b850-b85d-41e6-b818-d96f1ef86263___cb60ea39faca05abdaa6b8e5af14f62b.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/e05d36b6-afe0-4f26-8f49-8c20b21ddeb0___463bd9188dfae0d80cbc0e3e4f031307.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/07be0868-4274-4aff-8b0c-d02307d06922___1dac6be5a7a3ede888213bef499134da.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/6e58820f-503f-4158-ad1a-5d269da08123___d40bda99242e6a7c446b4afdaa1f89a5.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/234a6af6-1e5f-4c2d-860d-41436b2b7991___8b2506c84078e9dd3e8f6e40d5d5c2d6.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/c0014193-b52e-4262-b5db-aa380181cd11___18b7220f390f28433864d265c11f228f.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/4b9f10b4-f6fc-4dc9-9f2f-17cc6e4e18d4___350228ac9a4051372b32a5418cb8a397.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/abcc8540-6fd8-478f-aa12-cf1486a792ee___cbb2ca5b5a196cbb5daca8af9566b174.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/3b98fc3b-c0a3-4aa9-b0f3-d4b07f6b549e___51f5a104af84c83846b485a773b8afb5.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/5dc7d383-5992-4bba-b7e6-c43f45bb5f2e___f0b471f699e56d092a66d6ba65efab6d.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/d4722670-205b-40a3-8f0d-b9d15bbd7cba___f90be9d03e6fc272b52bd1d8e2e8038b.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/8840924e-033e-4434-ac4e-5f43b34e73f6___50bf4a9f02fa8fc8763ca9e774146a01.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ccd0d1c4-a1d4-48b6-9c1a-7942d288a5cd___71ed28bb1da71664d599d47a2011aece.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ce605433-d389-4822-9bc3-f5d1233671b1___4b387b9489585955a74e106290f5318d.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/98a4a572-a233-4f80-8354-035dd874d0cb___05775e3aa2f571826034d77b0c481c93.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/8bc4d926-7ce4-4965-854f-cfb8ef248272___788eae49be27c6e1fcb26785a794756c.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/245f2eee-f986-4c83-9c02-9a78c3e59210___4f73dad68463ded6d440ef4bd1da80e1.svg" rel="preload"/>
  <link as="image" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/56b7fa7d-e988-44b4-ae7a-cf0feac77dc1___c626cf071a1c767907025694423c1f51.svg" rel="preload"/>
  <link as="image" href="https://statics.cloud.carrefour.com.br/nav/assets/ebit-CtGrR4L0.png" rel="preload"/>
  <link href="data:image/x-icon;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAMAAAAoLQ9TAAAA5FBMVEVMaXEeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVskeVsn4LA4eVskeVskeVsn4LA74LA4eVsn4LA74LA4eVsn4LA4eVsn4LA74LA4eVsn4LA74LA74LA4eVsn4LA74LA74LA74LA74LA74LA74LA74LA74LA74LA74LA4eVsn4LA5CVJtFAAAASnRSTlMAQX4PzG0OAhZ1VA15plweQgTG+arCIgMI+pecoQqdjQHm8OUbBqsFryns9QL90hE+HEofJSSiZygiWixVWncY5f46bQtyluhn2DA4NKsAAAAJcEhZcwAACxMAAAsTAQCanBgAAACLSURBVHicnY9FFsIAFAMDtLTF3d3d3V3y738fHlLWPGY3q0yA/+ijXktF9Jjp6xE6pBFNpN9+u2BMNspIhp1PP+4PWJDNUlVhwAacRU5QSRaKJBU77iLAhiYWLK+yxZRkJRsnrQBmuxUGZD6HEI3XynyCbptBL9zqp2PYQ4Z06Z5vaQt+h0/Tfjz2AEc0FbAffOqBAAAAAElFTkSuQmCC" rel="icon" sizes="16x16" type="ico"/>
  <link href="https://www.carrefour.com.br/" rel="canonical"/>
  <title>
   Carrefour: As melhores promoções para você economizar
  </title>
  <meta og:title="Carrefour: As melhores promoções para você economizar"/>
  <script async="" id="rely-api-0" src="https://api.retargetly.com/loader?id=5061" type="text/javascript">
  </script>
  <script async="" data-id="CH620V3C77UDT6H4LJFG" src="https://analytics.tiktok.com/i18n/pixel/static/main.MTdkMTcwZmNjMQ.js" type="text/javascript">
  </script>
  <script async="" src="https://analytics.tiktok.com/i18n/pixel/events.js?sdkid=CH620V3C77UDT6H4LJFG&amp;lib=ttq" type="text/javascript">
  </script>
  <script async="" src="https://www.dwin1.com/17665.js" type="text/javascript">
  </script>
  <script async="" id="rely-api-0" src="https://api.retargetly.com/loader?id=5061" type="text/javascript">
  </script>
  <script async="" data-id="CH620V3C77UDT6H4LJFG" src="https://analytics.tiktok.com/i18n/pixel/static/main.MTdkMTcwZmNjMQ.js" type="text/javascript">
  </script>
  <script async="" src="https://analytics.tiktok.com/i18n/pixel/events.js?sdkid=CH620V3C77UDT6H4LJFG&amp;lib=ttq" type="text/javascript">
  </script>
  <script async="" src="https://www.dwin1.com/17665.js" type="text/javascript">
  </script>
  <script async="" id="rely-api-0" src="https://api.retargetly.com/loader?id=5061" type="text/javascript">
  </script>
  <script async="" data-id="CH620V3C77UDT6H4LJFG" src="https://analytics.tiktok.com/i18n/pixel/static/main.MTdkMTcwZmNjMQ.js" type="text/javascript">
  </script>
  <script async="" src="https://analytics.tiktok.com/i18n/pixel/events.js?sdkid=CH620V3C77UDT6H4LJFG&amp;lib=ttq" type="text/javascript">
  </script>
  <script async="" src="https://www.dwin1.com/17665.js" type="text/javascript">
  </script>
  <script async="" id="rely-api-0" src="https://api.retargetly.com/loader?id=5061" type="text/javascript">
  </script>
  <script async="" data-id="CH620V3C77UDT6H4LJFG" src="https://analytics.tiktok.com/i18n/pixel/static/main.MTdkMTcwZmNjMQ.js" type="text/javascript">
  </script>
  <script async="" src="https://analytics.tiktok.com/i18n/pixel/events.js?sdkid=CH620V3C77UDT6H4LJFG&amp;lib=ttq" type="text/javascript">
  </script>
  <script async="" src="https://www.dwin1.com/17665.js" type="text/javascript">
  </script>
  <script async="" id="rely-api-0" src="https://api.retargetly.com/loader?id=5061" type="text/javascript">
  </script>
  <script async="" src="https://analytics.tiktok.com/i18n/pixel/static/identify_47d087f9.js" type="text/javascript">
  </script>
  <script async="" data-id="CH620V3C77UDT6H4LJFG" src="https://analytics.tiktok.com/i18n/pixel/static/main.MTdkMTcwZmNjMQ.js" type="text/javascript">
  </script>
  <script async="" src="https://tags.creativecdn.com/zOEkqTmOFIKpuRyz1LKN.js">
  </script>
  <script async="" src="https://analytics.tiktok.com/i18n/pixel/events.js?sdkid=CH620V3C77UDT6H4LJFG&amp;lib=ttq" type="text/javascript">
  </script>
  <script async="" src="https://www.dwin1.com/17665.js" type="text/javascript">
  </script>
  <script async="" src="https://connect.facebook.net/signals/config/1541989059277940?v=2.9.228&amp;r=stable&amp;domain=www.carrefour.com.br&amp;hme=98a01a771f1571b63142a5ab6b1965d297e9ee4aa2fec3ece59f72d8c5b28e26&amp;ex_m=86%2C148%2C128%2C19%2C121%2C60%2C41%2C122%2C67%2C59%2C135%2C75%2C13%2C85%2C27%2C116%2C107%2C65%2C68%2C115%2C132%2C94%2C137%2C7%2C3%2C4%2C6%2C5%2C2%2C76%2C84%2C138%2C212%2C160%2C54%2C217%2C214%2C215%2C47%2C175%2C26%2C64%2C221%2C220%2C163%2C29%2C53%2C8%2C56%2C80%2C81%2C82%2C87%2C111%2C28%2C25%2C114%2C110%2C109%2C129%2C66%2C131%2C130%2C43%2C112%2C52%2C104%2C12%2C134%2C38%2C203%2C205%2C170%2C22%2C23%2C24%2C16%2C17%2C37%2C34%2C35%2C71%2C77%2C79%2C92%2C120%2C123%2C39%2C93%2C20%2C18%2C98%2C61%2C32%2C125%2C124%2C126%2C117%2C21%2C31%2C51%2C91%2C133%2C62%2C15%2C30%2C185%2C156%2C262%2C201%2C146%2C188%2C181%2C89%2C113%2C70%2C102%2C46%2C40%2C100%2C101%2C106%2C50%2C14%2C108%2C99%2C57%2C42%2C95%2C45%2C48%2C0%2C83%2C136%2C1%2C105%2C11%2C103%2C9%2C49%2C78%2C55%2C127%2C58%2C97%2C74%2C73%2C44%2C118%2C72%2C69%2C63%2C96%2C88%2C36%2C119%2C33%2C90%2C10%2C139">
  </script>
  <script async="" src="https://connect.facebook.net/en_US/fbevents.js" type="text/javascript">
  </script>
  <script async="" src="https://www.googletagmanager.com/gtag/js?id=G-XSP6W5L7L1&amp;cx=c&amp;gtm=4e5931" type="text/javascript">
  </script>
  <script async="" src="https://scripts.clarity.ms/0.8.27/clarity.js">
  </script>
  <script async="" src="https://www.googletagmanager.com/gtag/destination?id=G-SHP4RTV3MH&amp;cx=c&amp;gtm=4e5931" type="text/javascript">
  </script>
  <script async="" src="https://adtracker.pensebig.com.br/scripts/tracker.min.js" type="text/javascript">
  </script>
  <script async="" src="https://www.clarity.ms/tag/ez9svr899o?ref=gtm" type="text/javascript">
  </script>
  <script async="" src="https://www.googletagmanager.com/gtm.js?id=GTM-PZL6748">
  </script>
  <script>
   (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-PZL6748');
  </script>
  <link href="https://statics.cloud.carrefour.com.br/nav/assets/globals-zT5WDVuv.css" rel="stylesheet"/>
  <link href="https://statics.cloud.carrefour.com.br/nav/assets/index-YR8_oiA3.css" rel="stylesheet"/>
  <link href="https://statics.cloud.carrefour.com.br/nav/assets/product-card-Ct_SRy55.css" rel="stylesheet"/>
  <link href="https://statics.cloud.carrefour.com.br/nav/assets/use-send-view-item-list-inview-event-C_0Rqfo5.css" rel="stylesheet"/>
  <link as="script" crossorigin="" href="https://statics.cloud.carrefour.com.br/nav/assets/dynamic-shelf.lazy.component-DTbW_3Fn.js" rel="modulepreload"/>
  <script data-backend-url="https://app.securiti.ai" data-domain-uuid="b4c67b47-0415-44dd-b0b4-f0e2dc2e9688" data-skip-css="false" data-tenant-uuid="e90cbf5f-2197-4288-b3ed-a2bee3367563" defer="" src="https://cdn-prod.securiti.ai/consent/cookie-consent-sdk-loader.js">
  </script>
  <script src="https://carrefourservice.my.salesforce.com/embeddedservice/5.0/esw.min.js">
  </script>
  <link href="https://service.force.com/embeddedservice/5.0/esw.min.css" rel="stylesheet" type="text/css"/>
  <style class="cmp-pref-styles">
  </style>
  <script async="" defer="" src="//citydsp.com/dsp?h=www.carrefour.com.br&amp;r=0.5476643456294433" type="text/javascript">
  </script>
  <style id="inert-style">
   [inert] {
	pointer-events: none;
	cursor: default;
}

[inert], [inert] * {
	user-select: none;
	-webkit-user-select: none;
	-moz-user-select: none;
	-ms-user-select: none;
}
  </style>
  <script src="https://carrefourservice.my.salesforce.com/embeddedservice/5.0/esw.min.js">
  </script>
  <link href="https://service.force.com/embeddedservice/5.0/esw.min.css" rel="stylesheet" type="text/css"/>
  <meta content="O Carrefour tem tudo o que você precisa! As melhores promoções em eletrodomésticos, TVs, smartphones, móveis, supermercado e mais sem sair de casa." name="description"/>
  <script src="https://carrefourservice.my.salesforce.com/embeddedservice/5.0/esw.min.js">
  </script>
  <link href="https://service.force.com/embeddedservice/5.0/esw.min.css" rel="stylesheet" type="text/css"/>
 </head>
 <body class="font-ubuntu nfood">
  <noscript>
   <iframe height="0" src="https://www.googletagmanager.com/ns.php?id=GTM-PZL6748" style="display:none;visibility:hidden" title="noscript-gtm" width="0">
   </iframe>
  </noscript>
  <header class="w-full">
    <picture class="w-full flex justify-center">
     <source media="(min-width: 613px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ce2816be-a715-4ae9-af18-6e1db6975e92___803f43c483b1f56b25413aeb2da0f6da.png"/>
     <img alt="resgate" class="w-auto h-full object-cover" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/b191bf26-c33f-4e23-80ad-be9fed9e5a81___d80e1d533d47c5ca3e7c59a6b228d732.png?quality=8"/>
    </picture>
   </a>
   <nav aria-label="Navegação de aplicações" class="flex bg-primary text-white px-2" data-testid="header-top">
    <div class="container-default flex items-center justify-between">
     <ul class="flex flex-1 pt-2 space-x-1" data-testid="store-types">
      <li class="flex justify-center items-center w-full max-w-[120px] h-8 rounded-t font-bold hover:text-blue-brand hover:text-primary hover:bg-white bg-white text-primary">
       <a class="flex items-center text-[13px] uppercase" href="index.html">
        <svg class="hidden sm:block m-1" fill="none" height="22px" viewbox="0 0 27 22" xmlns="http://www.w3.org/2000/svg">
         <path d="M10.56 17.54v-2.873M6.519 17.875h8.276M17.6 5.5H3.52v9.167H17.6z" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10">
         </path>
         <circle cx="21" cy="16.5" fill=" #fff" r="0.5">
         </circle>
         <path d=" M22.91 10h-3.82c-.602 0-1.09.507-1.09 1.133v6.234c0 .626.488 1.133 1.09 1.133h3.82c.602 0 1.09-.507 1.09-1.133v-6.234c0-.626-.488-1.133-1.09-1.133" stroke=" currentColor" stroke-linecap=" round" stroke-linejoin=" round">
         </path>
        </svg>
        <span class="leading-none">
         shopping
        </span>
       </a>
      </li>
      <li class="flex justify-center items-center w-full max-w-[120px] h-8 rounded-t font-bold hover:text-blue-brand hover:text-primary hover:bg-white bg-white/15 text-white">
       <a class="flex items-center text-[13px] uppercase" href="mercado.php">
        <svg class="hidden sm:block m-1" fill="none" height="15px" viewbox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
         <path d="M7.5 8.438v2.395M5 8.438v2.395M10 8.438v2.395M3.125 5.443l2.5-4.193M11.875 5.443l-2.5-4.193M13.125 7.839v4.791c0 .318-.132.623-.366.847-.235.225-.553.351-.884.351h-8.75c-.332 0-.65-.126-.884-.35a1.17 1.17 0 0 1-.366-.848V7.84M.625 5.442h13.75" stroke="currentColor">
         </path>
        </svg>
        <span class="leading-none">
         mercado
        </span>
       </a>
      </li>
      <li class="flex justify-center items-center w-full max-w-[120px] h-8 rounded-t font-bold hover:text-blue-brand hover:text-primary hover:bg-white bg-white/15 text-white">
       <a class="flex items-center text-[13px] uppercase" href="drogaria.php">
        <svg class="hidden sm:block m-1" fill="currentColor" height="15px" viewbox="0 0 15 16" xmlns="http://www.w3.org/2000/svg">
         <g clip-path="url(#pharmacy_svg__a)" clip-rule="evenodd" fill-rule="evenodd">
          <path d="M1.75.952c.259-.12.536-.181.817-.181h9.685v.354-.354c.566 0 1.11.25 1.51.696s.624 1.048.624 1.677v9.873c0 .629-.225 1.232-.625 1.677s-.942.695-1.509.696H2.567c-.28 0-.558-.062-.817-.18a2.1 2.1 0 0 1-.693-.515 2.4 2.4 0 0 1-.463-.77 2.6 2.6 0 0 1-.163-.908V3.144c0-.312.055-.62.163-.908.107-.288.264-.55.463-.77.198-.22.433-.395.693-.514m10.502.527H2.567a1.4 1.4 0 0 0-.573.127 1.5 1.5 0 0 0-.487.36c-.139.155-.249.339-.324.541a1.8 1.8 0 0 0-.114.637v9.873c0 .218.038.435.114.637.075.202.185.385.324.54.14.154.305.277.487.36.181.084.376.127.573.127h9.685m0 0c.397 0 .778-.176 1.058-.488s.438-.735.438-1.176V3.144c0-.441-.157-.864-.438-1.177a1.43 1.43 0 0 0-1.058-.488">
          </path>
          <path d="M5.852 4.22c0-.195.142-.353.318-.353h2.494c.176 0 .32.158.32.354v2.122h1.907c.176 0 .319.158.319.354v2.767c0 .196-.143.354-.319.354H8.985v2.126c0 .196-.143.354-.319.354H6.172c-.176 0-.319-.158-.319-.354V9.822h-1.91c-.175 0-.318-.158-.318-.354V6.697c0-.196.143-.354.319-.354h1.908zm.637.355v2.057c0 .11-.04.218-.11.296a.36.36 0 0 1-.267.123h-1.85v2.063h1.91c.176 0 .319.158.319.354v2.122h1.856V9.464c0-.196.143-.354.32-.354h1.905V7.05H8.664c-.176 0-.318-.158-.318-.354V4.575z">
          </path>
         </g>
         <defs>
          <clippath id="pharmacy_svg__a">
           <path d="M0 .5h15v15H0z">
           </path>
          </clippath>
         </defs>
        </svg>
        <span class="leading-none">
         drogaria
        </span>
       </a>
      </li>
      <li class="flex justify-center items-center w-full max-w-[120px] h-8 rounded-t font-bold hover:text-blue-brand hover:text-primary hover:bg-white bg-white/15 text-white">
       <a class="flex items-center text-[13px] uppercase" href="serviços.php">
        <svg class="hidden sm:block m-1" fill="none" height="15px" viewbox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
         <path d="M1.25 4.09h12.5M13.75 4.09l-3.41-2.84H4.66L1.25 4.09v9.66h12.5z" stroke="currentColor">
         </path>
         <path d="M9.205 8.068h-3.41V4.091L6.933 1.25H8.07l1.136 2.84z" stroke="currentColor">
         </path>
        </svg>
        <span class="leading-none">
         serviços
        </span>
       </a>
      </li>
     </ul>
     <ul class="hidden lg:flex flex-none space-x-8 text-sm relative">
      <li>
       <div class="relative group">
        <span class="flex text-xs">
         <span class="cursor-pointer hover:underline">
          Nossas lojas
         </span>
        </span>
        <div class="absolute hidden left-1/2 transform -translate-x-1/2 w-auto min-w-[150px] group-hover:block z-dropdown">
         <div class="absolute left-1/2 transform -translate-x-1/2 top-[2px] w-3 h-3 bg-white border-t border-l rotate-45">
         </div>
         <ul aria-labelledby="options-menu" aria-orientation="vertical" class="border rounded-md shadow-lg bg-background z-10 py-1 mt-2" role="menu">
          <li>
           <a class="block px-4 py-2 text-sm text-gray-700 hover:underline hover:text-primary whitespace-nowrap" href="https://www.carrefour.com.br/localizador-de-lojas" role="menuitem">
            Encontre uma Loja
           </a>
          </li>
          <li>
           <a class="block px-4 py-2 text-sm text-gray-700 hover:underline hover:text-primary whitespace-nowrap" href="https://www.carrefour.com.br/grupo-carrefour" role="menuitem">
            Grupo carrefour
           </a>
          </li>
          <li>
           <a class="block px-4 py-2 text-sm text-gray-700 hover:underline hover:text-primary whitespace-nowrap" href="https://www.carrefour.com.br/institucional/ofertas-das-lojas" role="menuitem">
            Ofertas das Lojas
           </a>
          </li>
         </ul>
        </div>
       </div>
      </li>
      <li>
       <div class="relative group">
        <span class="flex text-xs">
         <a class="cursor-pointer hover:underline" href="https://www.carrefour.com.br/atendimento">
          Atendimento
         </a>
        </span>
       </div>
      </li>
      <li>
       <div class="relative group">
        <span class="flex text-xs">
         <svg class="mr-1" fill="none" height="14px" width="14px" xmlns="http://www.w3.org/2000/svg">
          <path d="M4.502 11.07V7.417L3.26 4.005a.665.665 0 0 0-.73-.444.64.64 0 0 0-.486.849l1.618 4.448a.16.16 0 0 1-.227.196l-1.573-.852a.802.802 0 0 0-.913 1.31l3.972 3.387a4.3 4.3 0 0 1-.419-1.828Zm1.635-6.66a1.36 1.36 0 0 1 1.044.99l.011.04.111.896.545-.971-1.301-3.58a.665.665 0 0 0-.73-.444.64.64 0 0 0-.488.85zm2.126.217.825-1.467a.64.64 0 0 0-.897-.295.665.665 0 0 0-.274.81zM4.52 5.59a1.4 1.4 0 0 1 .946-1.148l-.836-2.3a.665.665 0 0 0-.73-.445.64.64 0 0 0-.488.851L4.52 5.591Z" fill="currentColor">
          </path>
          <path d="M14.951 6.98a.69.69 0 0 0-.834.301l-1.412 2.474a.32.32 0 0 1-.557-.318l2.527-4.424a.666.666 0 0 0-.133-.844.64.64 0 0 0-.964.178l-2.544 4.455a.32.32 0 0 1-.557-.318l2.686-4.703a.664.664 0 0 0-.133-.846.64.64 0 0 0-.964.178L9.363 7.846a.32.32 0 0 1-.556-.318l2.05-3.59a.665.665 0 0 0-.133-.843.64.64 0 0 0-.964.178l-2.614 4.65a.16.16 0 0 1-.298-.06L6.559 5.56a.72.72 0 0 0-.758-.538.75.75 0 0 0-.658.762v5.283A3.68 3.68 0 0 0 7 14.251a3.93 3.93 0 0 0 5.388-1.354l2.862-5.012a.64.64 0 0 0-.298-.904Z" fill="currentColor">
          </path>
         </svg>
         <a class="cursor-pointer hover:underline" href="https://pessoalize.callvideo.io/carrefour">
          Atendimento em libras
         </a>
        </span>
       </div>
      </li>
      <li>
       <div class="relative group">
        <span class="flex text-xs">
         <a class="cursor-pointer hover:underline" href="https://www.carrefour.com.br/meucarrefour">
          Baixe o app
         </a>
        </span>
       </div>
      </li>
     </ul>
    </div>
   </nav>
   <div class="h-[112px] md:h-[76px]">
    <div class="flex flex-col items-center bg-background px-2 relative">
     <div class="container-default items-center justify-between py-4">
      <div class="flex md:hidden items-center">
       <button aria-label="Abrir menu lateral" class="md:justify-center mr-3" data-testid="sidebar-menu-toggle" type="button">
        <svg fill="none" height="24" width="24" xmlns="http://www.w3.org/2000/svg">
         <path d="M1 12h22M1 5h22M1 19h22" stroke="#1E5BC6" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2">
         </path>
        </svg>
       </button>
       <a data-discover="true" href="/" title="Carrefour - Home">
        <svg class="mr-3" fill="none" height="28" viewbox="0 0 35 24" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M10.015.686A.24.24 0 0 1 10.181.6a.16.16 0 0 1 .112.059.16.16 0 0 1 .034.122.3.3 0 0 1-.083.182 16.9 16.9 0 0 0-3.752 10.77 16.72 16.72 0 0 0 3.751 10.701.3.3 0 0 1 .084.183.17.17 0 0 1-.035.123.16.16 0 0 1-.112.058.23.23 0 0 1-.165-.087L.757 13.294A2.04 2.04 0 0 1 0 11.7a2.06 2.06 0 0 1 .757-1.592z" fill="#E81E26" fill-rule="evenodd">
         </path>
         <path clip-rule="evenodd" d="M17.8 0c-3.724 0-5.177 5.492-5.177 12.035C12.623 18.58 14.077 24 17.8 24c2.235 0 4.14-1.362 4.147-2.481a.97.97 0 0 0-.287-.684 4.4 4.4 0 0 1-1.045-1.383 4.45 4.45 0 0 1-.433-1.684 3.13 3.13 0 0 1 .82-2.138 3.07 3.07 0 0 1 2.047-.99c1.896 0 3.015 1.55 3.015 3.555a8.54 8.54 0 0 1-1.626 4.752.3.3 0 0 0-.048.16c0 .098.056.181.141.181a.26.26 0 0 0 .177-.096l9.514-9.57a2.06 2.06 0 0 0 .778-1.62 2.08 2.08 0 0 0-.778-1.618L24.708.81a.26.26 0 0 0-.177-.096c-.086 0-.141.083-.141.182q0 .089.048.162a8.53 8.53 0 0 1 1.626 4.749c0 2.005-1.114 3.557-3.015 3.557a3.07 3.07 0 0 1-2.047-.992 3.13 3.13 0 0 1-.82-2.138c.032-.584.18-1.156.433-1.683A4.4 4.4 0 0 1 21.66 3.17a.96.96 0 0 0 .287-.684C21.94 1.364 20.035 0 17.8 0" fill="#1E5BC6" fill-rule="evenodd">
         </path>
        </svg>
       </a>
      </div>
      <a data-discover="true" href="/" title="Carrefour - Home">
       <svg class="mr-3 hidden md:block" fill="none" viewbox="0 0 170 32" width="150" xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" d="M136.594.915a.31.31 0 0 1 .22-.115.214.214 0 0 1 .197.242.38.38 0 0 1-.112.242 22.5 22.5 0 0 0-5.016 14.36 22.26 22.26 0 0 0 5.015 14.269.4.4 0 0 1 .112.243.2.2 0 0 1-.007.087.2.2 0 0 1-.04.076.2.2 0 0 1-.15.079.31.31 0 0 1-.22-.117l-12.379-12.556a2.72 2.72 0 0 1-1.012-2.123 2.74 2.74 0 0 1 1.012-2.124z" fill="#E81E26" fill-rule="evenodd">
        </path>
        <path clip-rule="evenodd" d="M147.001 0c-4.978 0-6.922 7.322-6.922 16.047S142.024 32 147.001 32c2.989 0 5.536-1.816 5.545-3.308a1.27 1.27 0 0 0-.384-.912 5.9 5.9 0 0 1-1.396-1.844 5.9 5.9 0 0 1-.579-2.245 4.16 4.16 0 0 1 1.095-2.85 4.1 4.1 0 0 1 2.738-1.32c2.535 0 4.031 2.065 4.031 4.739a11.36 11.36 0 0 1-2.173 6.336.4.4 0 0 0-.065.214c0 .13.075.24.189.24a.35.35 0 0 0 .236-.127l12.721-12.761A2.74 2.74 0 0 0 170 16.004a2.745 2.745 0 0 0-1.041-2.158L156.238 1.081a.35.35 0 0 0-.236-.128c-.115 0-.189.11-.189.243a.4.4 0 0 0 .065.216 11.35 11.35 0 0 1 2.173 6.332c0 2.673-1.49 4.743-4.031 4.743a4.1 4.1 0 0 1-2.737-1.323 4.17 4.17 0 0 1-1.096-2.85 5.877 5.877 0 0 1 1.975-4.088 1.28 1.28 0 0 0 .384-.912C152.538 1.818 149.99 0 147.001 0M2.569 22.653a10.14 10.14 0 0 1-2.563-7.09c-.058-2.575.839-5.079 2.515-7.024a7.9 7.9 0 0 1 2.624-1.974 7.8 7.8 0 0 1 3.196-.725c3.943.007 6.73 2.867 6.747 5.34a2.14 2.14 0 0 1-.463 1.575 2.11 2.11 0 0 1-1.44.772 2 2 0 0 1-1.416-.553 2.09 2.09 0 0 1-.599-1.535 2.3 2.3 0 0 1 .668-1.58c-.32-.55-.783-1-1.34-1.3a3.4 3.4 0 0 0-1.817-.406 3.93 3.93 0 0 0-1.942.568 3.96 3.96 0 0 0-1.407 1.461 10 10 0 0 0-1.315 5.35 9.75 9.75 0 0 0 1.362 5.334c.347.601.84 1.103 1.433 1.458a4.04 4.04 0 0 0 1.956.573 3.4 3.4 0 0 0 1.816-.402c.557-.3 1.02-.75 1.339-1.3a2.27 2.27 0 0 1-.667-1.57 2.11 2.11 0 0 1 .6-1.542c.382-.362.89-.56 1.415-.551a2.1 2.1 0 0 1 1.439.767 2.12 2.12 0 0 1 .463 1.57c-.013 2.487-2.803 5.335-6.747 5.343a8 8 0 0 1-3.191-.67 8.05 8.05 0 0 1-2.666-1.89m0 0a10.14 10.14 0 0 1-2.563-7.09c-.058-2.575.839-5.079 2.515-7.024a7.9 7.9 0 0 1 2.624-1.974 7.8 7.8 0 0 1 3.196-.725c3.943.007 6.73 2.867 6.747 5.34a2.14 2.14 0 0 1-.463 1.575 2.11 2.11 0 0 1-1.44.772 2 2 0 0 1-1.416-.553 2.09 2.09 0 0 1-.599-1.535 2.3 2.3 0 0 1 .668-1.58c-.32-.55-.783-1-1.34-1.3a3.4 3.4 0 0 0-1.817-.406 3.93 3.93 0 0 0-1.942.568 3.96 3.96 0 0 0-1.407 1.461 10 10 0 0 0-1.315 5.35 9.75 9.75 0 0 0 1.362 5.334c.347.601.84 1.103 1.433 1.458a4.04 4.04 0 0 0 1.956.573 3.4 3.4 0 0 0 1.816-.402c.557-.3 1.02-.75 1.339-1.3a2.27 2.27 0 0 1-.667-1.57 2.11 2.11 0 0 1 .6-1.542c.382-.362.89-.56 1.415-.551a2.1 2.1 0 0 1 1.439.767 2.12 2.12 0 0 1 .463 1.57c-.013 2.487-2.803 5.335-6.747 5.343a8 8 0 0 1-3.191-.67 8.05 8.05 0 0 1-2.666-1.89m0 0a10.14 10.14 0 0 1-2.563-7.09c-.058-2.575.839-5.079 2.515-7.024a7.9 7.9 0 0 1 2.624-1.974 7.8 7.8 0 0 1 3.196-.725c3.943.007 6.73 2.867 6.747 5.34a2.14 2.14 0 0 1-.463 1.575 2.11 2.11 0 0 1-1.44.772 2 2 0 0 1-1.416-.553 2.09 2.09 0 0 1-.599-1.535 2.3 2.3 0 0 1 .668-1.58c-.32-.55-.783-1-1.34-1.3a3.4 3.4 0 0 0-1.817-.406 3.93 3.93 0 0 0-1.942.568 3.96 3.96 0 0 0-1.407 1.461 10 10 0 0 0-1.315 5.35 9.75 9.75 0 0 0 1.362 5.334c.347.601.84 1.103 1.433 1.458a4.04 4.04 0 0 0 1.956.573 3.4 3.4 0 0 0 1.816-.402c.557-.3 1.02-.75 1.339-1.3a2.27 2.27 0 0 1-.667-1.57 2.11 2.11 0 0 1 .6-1.542c.382-.362.89-.56 1.415-.551a2.1 2.1 0 0 1 1.439.767 2.12 2.12 0 0 1 .463 1.57c-.013 2.487-2.803 5.335-6.747 5.343a8 8 0 0 1-3.191-.67 8.05 8.05 0 0 1-2.666-1.89m56.868-6.415c.254-.005.323-.065.372-.15.056-.155.078-.322.063-.487a2.46 2.46 0 0 0-.716-1.733 2.42 2.42 0 0 0-1.727-.709c-1.847 0-2.595 1.532-2.716 3.08h4.723999999999999m-36.674 2.206c-1.416.016-2.366.706-2.377 2.069a2.07 2.07 0 0 0 .602 1.571 2.04 2.04 0 0 0 1.566.593 3 3 0 0 0 2.278-1.198v-1.884a.96.96 0 0 0-.512-.765 2.9 2.9 0 0 0-1.556-.382zm53.941-.763c.006 3.654 1.539 5.226 3.044 5.23 1.72 0 2.964-1.574 2.975-4.65a7 7 0 0 0-.903-3.762 2.6 2.6 0 0 0-.929-.963 2.6 2.6 0 0 0-1.28-.373c-1.786 0-2.897 1.671-2.907 4.518m-44.751 6.955c-.553-.158-.908-.475-.907-.947.007-.21.058-.414.149-.602l.03-.068.071-.014c.321-.065.623-.203.883-.404.323-.284.455-.678.458-1.781v-5.558c-.027-.938-.238-1.265-.99-1.287q-.3.004-.597.067l-.116.02-.042-.111a1.7 1.7 0 0 1-.12-.606c.019-1.107 1.193-1.676 1.988-1.93.28-.095.575-.145.87-.15 1.082 0 1.665.784 1.917 1.795a3.7 3.7 0 0 1 1.218-1.356 3.7 3.7 0 0 1 1.714-.607 1.99 1.99 0 0 1 1.477.568 2.01 2.01 0 0 1 .606 1.47 1.86 1.86 0 0 1-.47 1.33c-.326.364-.78.584-1.266.61a1.65 1.65 0 0 1-1.065-.375 1.67 1.67 0 0 1-.577-.976c-.613.208-1.485 1-1.495 3.74v3.353c0 1.1.155 1.494.476 1.776.356.215.752.354 1.163.41l.072.014.03.068c.098.202.153.422.162.646 0 .45-.324.76-.848.911-.77.182-1.56.258-2.351.224a9.2 9.2 0 0 1-2.44-.23m10.731 0c-.554-.158-.91-.475-.909-.947.01-.21.06-.414.15-.602l.03-.068.072-.014c.319-.065.619-.203.876-.404.323-.284.456-.678.458-1.781v-5.558c-.026-.938-.237-1.265-.986-1.287a3 3 0 0 0-.599.067l-.115.02-.042-.111a1.7 1.7 0 0 1-.12-.606c.019-1.107 1.193-1.676 1.986-1.93.283-.095.578-.146.876-.15 1.081 0 1.665.784 1.916 1.798a3.7 3.7 0 0 1 1.217-1.359 3.66 3.66 0 0 1 1.715-.607 1.99 1.99 0 0 1 1.475.568 2.01 2.01 0 0 1 .606 1.469 1.86 1.86 0 0 1-.47 1.33c-.326.364-.781.584-1.266.61a1.64 1.64 0 0 1-1.065-.375 1.66 1.66 0 0 1-.576-.976c-.614.208-1.49 1-1.496 3.74v3.353c.004 1.1.158 1.495.477 1.776a3.1 3.1 0 0 0 1.164.41l.071.014.03.068c.097.202.152.422.16.646.005.45-.323.76-.846.911-.77.182-1.56.258-2.35.224a9.2 9.2 0 0 1-2.439-.229m22.708 0c-.558-.16-.918-.474-.917-.952.007-.207.057-.411.148-.598l.03-.067.07-.014a2.1 2.1 0 0 0 .883-.404c.322-.284.454-.678.46-1.781v-7.311l-1.895-.069-.034-.088a1.9 1.9 0 0 1-.145-.688 1.17 1.17 0 0 1 .344-.855 1.15 1.15 0 0 1 .854-.334h.828v-.808a6.85 6.85 0 0 1 .831-3.815 4.4 4.4 0 0 1 1.716-1.547 4.36 4.36 0 0 1 2.258-.457c2.453 0 4.514 1.186 4.527 3.088a1.77 1.77 0 0 1-.468 1.287 1.75 1.75 0 0 1-1.242.56 1.7 1.7 0 0 1-1.172-.513 1.73 1.73 0 0 1-.493-1.188c.003-.343.1-.679.28-.97a1.92 1.92 0 0 0-1.227-.372 1.5 1.5 0 0 0-1.445.731 3.85 3.85 0 0 0-.35 1.873v2.104h3.253l.038.088c.092.224.14.464.141.706.015.327-.095.647-.307.896a1.28 1.28 0 0 1-.832.444q-.363.032-.729.026c-.541 0-1.076-.04-1.475-.048v7.254c0 1.096.175 1.489.498 1.775.413.218.863.357 1.327.41l.071.014.03.069c.083.172.128.361.133.553 0 .5-.394.818-.99.985a9.7 9.7 0 0 1-2.552.243 9.3 9.3 0 0 1-2.447-.228zm38.709 0c-.556-.158-.914-.473-.912-.947.008-.21.059-.415.149-.603l.03-.067.07-.014c.32-.064.621-.204.877-.408.331-.28.459-.674.459-1.778V15.26c-.025-.938-.231-1.265-.983-1.287a3 3 0 0 0-.597.067l-.115.021-.044-.112a1.7 1.7 0 0 1-.116-.595c.019-1.113 1.193-1.686 1.983-1.941.287-.095.587-.146.89-.15 1.072 0 1.655.794 1.901 1.822a3.7 3.7 0 0 1 1.21-1.373 3.65 3.65 0 0 1 1.716-.618 1.98 1.98 0 0 1 1.478.566 2.006 2.006 0 0 1 .604 1.472c.025.487-.141.964-.464 1.328a1.83 1.83 0 0 1-1.258.613 1.66 1.66 0 0 1-1.071-.374 1.7 1.7 0 0 1-.585-.978c-.613.208-1.468.999-1.477 3.74v3.353c.004 1.1.152 1.5.452 1.776.36.211.757.35 1.169.41l.071.014.029.068c.099.204.155.426.164.652 0 .448-.321.757-.842.906a8.6 8.6 0 0 1-2.342.224 9.2 9.2 0 0 1-2.444-.229zm-24.49.415a6.4 6.4 0 0 1-2.512-.49 6.4 6.4 0 0 1-2.123-1.438 7.14 7.14 0 0 1-1.927-5.063 6.8 6.8 0 0 1 1.886-4.886 6.672 6.672 0 0 1 4.79-2.056 6.4 6.4 0 0 1 4.723 1.924 7.64 7.64 0 0 1 1.857 5.044 7.64 7.64 0 0 1-1.917 5.02 6.6 6.6 0 0 1-2.193 1.46 6.55 6.55 0 0 1-2.584.481zm-28.325-6.727a7.6 7.6 0 0 1 1.825-5.173 6.3 6.3 0 0 1 2.174-1.535 6.3 6.3 0 0 1 2.608-.499 5.1 5.1 0 0 1 2.173.394 5.1 5.1 0 0 1 1.809 1.277 5.25 5.25 0 0 1 1.283 3.432 3.97 3.97 0 0 1-.438 1.885l-.038.075h-7.99a4.03 4.03 0 0 0 1.203 2.977 3.97 3.97 0 0 0 2.988 1.127 4.27 4.27 0 0 0 3.214-1.441l.088-.113.111.088a1.24 1.24 0 0 1 .473 1.084c-.008 1.39-1.577 3.17-5.06 3.176a6.48 6.48 0 0 1-4.615-2.024 6.603 6.603 0 0 1-1.808-4.73m46.1 6.136a3.6 3.6 0 0 1-.473-1.263c-.13.153-.282.317-.514.547a4.6 4.6 0 0 1-3.243 1.334 4.16 4.16 0 0 1-3.295-1.46c-1.148-1.419-1.14-3.218-1.14-5.774v-2.463c-.023-.997-.326-1.337-1.218-1.362q-.189 0-.378.024l-.107.012-.039-.104a1.5 1.5 0 0 1-.103-.53c.028-1.19 1.483-1.827 2.337-2.01q.423-.082.853-.098a1.82 1.82 0 0 1 1.533.648 2.66 2.66 0 0 1 .453 1.656l-.022 4.206a9.3 9.3 0 0 0 .438 3.462c.136.353.384.651.705.85s.697.286 1.072.25c.409.022.815-.073 1.173-.273s.652-.499.85-.86a5.06 5.06 0 0 0 .534-2.466v-3.405c-.024-.997-.328-1.338-1.22-1.362a3 3 0 0 0-.376.024l-.109.012-.04-.104a1.5 1.5 0 0 1-.103-.53c.029-1.19 1.482-1.827 2.341-2.01q.424-.083.853-.098a1.83 1.83 0 0 1 1.537.648c.331.485.491 1.068.454 1.656 0 .482-.044 1.339-.044 4.92 0 1.513-.024 2.318-.024 2.558.022 1.032.358 1.495 1.279 1.515q.144-.001.313-.02l.106-.011.04.104q.1.25.103.518c-.035 1.162-1.49 1.628-2.339 1.804q-.395.075-.799.093h-.017a1.54 1.54 0 0 1-1.372-.637m-80.49-3.713a3.8 3.8 0 0 1 .378-1.745 3.8 3.8 0 0 1 1.133-1.374 6.22 6.22 0 0 1 3.803-1.107c.9-.011 1.792.155 2.628.488v-1.484c-.022-1.5-.568-2.347-2.19-2.366a5.4 5.4 0 0 0-1.537.278q.082.32.088.649c.01.473-.147.935-.446 1.3a1.6 1.6 0 0 1-1.242.546 1.68 1.68 0 0 1-1.191-.54 1.7 1.7 0 0 1-.452-1.234c.02-1.818 2.149-3.04 4.995-3.04 2.255 0 3.671.553 4.428 1.562.687.904.719 2.225.722 4.09v4.852c.013.94.526 1.197 1.656 1.378l.13.017-.009.137c-.01.512-.222.998-.588 1.353s-.857.55-1.365.54q-.13.012-.253.012a2.47 2.47 0 0 1-1.389-.386 2.5 2.5 0 0 1-.941-1.096 5.88 5.88 0 0 1-3.733 1.514 4.34 4.34 0 0 1-3.237-1.175 4.4 4.4 0 0 1-1.389-3.17" fill="#1E5BC6" fill-rule="evenodd">
        </path>
       </svg>
      </a>
      <form action="/busca" autocomplete="off" class="relative md:z-auto items-center max-w-[35%] w-full hidden md:flex mb-0" data-discover="true" method="get">
       <input class="flex h-9 w-full px-2 py-2 border rounded-l-md text-sm border-default focus-visible:outline-none" data-testid="search-bar" name="term" placeholder="Pesquise por produtos ou marcas" required="" type="text" value=""/>
       <button aria-label="Buscar produtos" class="inline-flex items-center justify-center text-white rounded-r-md bg-default h-9 px-3 py-2 w-12" data-testid="search-button" type="submit">
        <svg fill="none" height="20" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
         <path d="M10 4a6 6 0 1 0 0 12 6 6 0 0 0 0-12m-8 6a8 8 0 1 1 14.32 4.906l5.387 5.387a1 1 0 0 1-1.414 1.414l-5.387-5.387A8 8 0 0 1 2 10" fill="currentColor">
         </path>
        </svg>
       </button>
      </form>
      <div class="flex items-center space-x-7" data-testid="header-options">
       <div class="relative group">
        <a aria-label="Área do cliente" class="flex items-center hover:text-default max-w-40" href="https://www.carrefour.com.br/login?returnUrl=/">
         <svg color="#1E5BC6" fill="currentColor" height="28" viewbox="0 0 22 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M11 12.96a5.6 5.6 0 0 0 5.6-5.6V6.4a5.6 5.6 0 0 0-11.2 0v.936A5.6 5.6 0 0 0 11 12.96M7.296 6.4a3.704 3.704 0 0 1 7.408 0v.936a3.704 3.704 0 0 1-7.408 0zM17.848 15.791A27 27 0 0 0 11 14.775a27 27 0 0 0-6.848 1.016 4.69 4.69 0 0 0-3.448 4.52V23.2h20.592v-2.888a4.69 4.69 0 0 0-3.448-4.52m1.528 5.512H2.624v-.992a2.776 2.776 0 0 1 2.032-2.672A25.1 25.1 0 0 1 11 16.695c2.146.043 4.278.36 6.344.944a2.775 2.775 0 0 1 2.032 2.672z" fill="currentColor">
          </path>
         </svg>
         <div class="hidden xl:flex flex-col ml-2">
          <span class="text-xs leading-tight font-medium">
           Bem-vindo
          </span>
          <span class="text-xs leading-none">
           Entre ou cadastre-se
          </span>
         </div>
        </a>
        <div class="absolute hidden left-1/2 transform -translate-x-1/2 w-auto min-w-[150px] group-hover:block z-dropdown">
         <div class="absolute left-1/2 transform -translate-x-1/2 top-[2px] w-3 h-3 bg-white border-t border-l rotate-45">
         </div>
         <ul aria-labelledby="options-menu" aria-orientation="vertical" class="border rounded-md shadow-lg bg-background z-10 py-1 mt-2" role="menu">
          <li>
           <a class="block px-4 py-2 text-sm text-gray-700 hover:underline hover:text-primary whitespace-nowrap" href="https://www.carrefour.com.br/login?returnUrl=/" role="menuitem">
            Entre ou Cadastre-se
           </a>
          </li>
          <li>
           <a class="block px-4 py-2 text-sm text-gray-700 hover:underline hover:text-primary whitespace-nowrap" href="https://www.carrefour.com.br/account/#orders" role="menuitem">
            Meus Pedidos
           </a>
          </li>
          <li>
           <a class="block px-4 py-2 text-sm text-gray-700 hover:underline hover:text-primary whitespace-nowrap" href="https://www.carrefour.com.br/account/#addresses" role="menuitem">
            Meus Endereços
           </a>
          </li>
          <li>
           <a class="block px-4 py-2 text-sm text-gray-700 hover:underline hover:text-primary whitespace-nowrap" href="https://www.carrefour.com.br/account/#profile" role="menuitem">
            Dados Pessoais
           </a>
          </li>
         </ul>
        </div>
       </div>
       <a aria-label="Benefícios meu Carrefour" class="flex items-center hover:text-default" href="https://www.carrefour.com.br/meucarrefour">
        <svg height="33" viewbox="0 0 33 33" width="33" xmlns="http://www.w3.org/2000/svg">
         <g clip-path="url(#a)">
          <path d="m28.676 19.138.059-.009-.434-2.46c-.172-.976-1.095-1.638-2.05-1.47l-9.967 1.758.017.096a.131.131 0 0 1-.105.154l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.152l.032.179a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.152l.032.179a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.152l.031.178a.131.131 0 0 1 .15.109l.04.22a.131.131 0 0 1-.105.152l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.109l.039.22a.131.131 0 0 1-.105.152l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.017.096 9.967-1.757c.956-.169 1.597-1.106 1.425-2.082l-.434-2.46-.058.011c-.91.16-1.779-.462-1.942-1.391-.164-.93.44-1.814 1.348-1.974Z" fill="#000">
          </path>
          <path d="M18.17 28.407a.131.131 0 0 1-.15-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.152l-.032-.179a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.15-.109l-.04-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.039-.219a.131.131 0 0 1 .105-.152l-.032-.178a.132.132 0 0 1-.15-.109l-.04-.22a.131.131 0 0 1 .106-.152l-.032-.178a.131.131 0 0 1-.15-.109l-.04-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.15-.109l-.018-.096-9.967 1.758c-.955.168-1.596 1.105-1.424 2.082l.434 2.46c.02-.005.04-.01.062-.013.909-.16 1.778.463 1.942 1.392.164.929-.44 1.812-1.35 1.972l-.062.01.434 2.46c.172.976 1.095 1.637 2.05 1.469l9.967-1.758-.016-.096a.131.131 0 0 1 .104-.153l-.031-.178Zm5.368-4.385.103.585-.699.123-.103-.585c-.678.053-1.205-.106-1.626-.396l.426-.93c.363.254.873.43 1.446.328.365-.064.57-.266.533-.472-.043-.244-.337-.291-.8-.31-.711-.02-1.712-.029-1.89-1.044-.115-.65.274-1.308 1.137-1.567l-.107-.604.699-.123.107.61c.515-.024.997.097 1.403.343l-.452.895a1.94 1.94 0 0 0-1.26-.235c-.359.063-.471.235-.438.422.04.225.31.257.792.264.718.026 1.71.063 1.882 1.034.136.772-.26 1.392-1.153 1.662Zm3.552 1.095c.003-.004.006-.005.008-.006.004 0 .008.003.009.008 0 .003 0 .006-.003.01a.813.813 0 0 0-.094.55.8.8 0 0 0 .277.483.015.015 0 0 1 .005.008c.001.005-.001.01-.005.01-.003 0-.006 0-.01-.002l-.538-.373a.098.098 0 0 1-.027-.153l.379-.535Zm.347-.101c-.18.032-.204.305-.15.615.055.31.17.554.35.523.108-.02.189-.1.18-.153a.046.046 0 0 0-.02-.03c-.06-.042-.089-.088-.097-.133-.015-.085.046-.16.112-.172.091-.017.158.047.175.142a.406.406 0 0 1-.039.24.013.013 0 0 0 0 .008c0 .004.004.008.008.007.002 0 .005-.002.007-.006l.38-.535a.099.099 0 0 0-.027-.153l-.54-.373-.009-.003c-.004.001-.006.005-.005.01a.01.01 0 0 0 .003.007.407.407 0 0 1 .119.212c.016.095-.024.178-.116.194-.066.012-.15-.039-.164-.124-.008-.044.003-.098.045-.158a.046.046 0 0 0 .009-.035c-.01-.053-.114-.102-.221-.083Zm-1.271-.263c.002-.057.006-.169.005-.23a.27.27 0 0 0-.029-.111c-.008-.018.007-.03.018-.039a.13.13 0 0 1 .046-.025c.054-.017.085.02.099.091 0 .007.005.008.007.003a.79.79 0 0 1 .02-.04.17.17 0 0 1 .114-.092c.02-.004.037 0 .052.011.037.026.054.085.06.108.004.013.019.073.03.124.01.039.027.037.035.009.007-.023.082-.21.093-.232a.501.501 0 0 1 .052-.079.1.1 0 0 1 .053-.033.088.088 0 0 1 .057.006c.014.007.04.027.067.104.026.075.072.182.09.208.017.027.04.038.055.037.07-.006.135-.074.172-.105.002-.001.012 0 .016-.002a.148.148 0 0 1 .013-.01l.014-.008a.033.033 0 0 1 .01-.004h.01a.041.041 0 0 1 .021.015.026.026 0 0 1 .006.013c0 .006 0 .014-.004.023a.263.263 0 0 1-.031.056c-.006.01-.007.004-.013.01a.565.565 0 0 1-.197.134c-.056.019-.12.018-.16-.036-.046-.062-.087-.174-.116-.24-.005-.01-.022.02-.036.055-.014.035-.1.238-.123.282a.192.192 0 0 1-.032.046.065.065 0 0 1-.035.02.094.094 0 0 1-.047 0 .066.066 0 0 1-.034-.029 1.06 1.06 0 0 1-.044-.156.821.821 0 0 0-.025-.103c-.007-.024-.017-.033-.024-.034-.007 0-.023.027-.035.054a16.57 16.57 0 0 0-.106.375c-.005.02-.017.046-.05.047a.367.367 0 0 1-.055-.005c-.043-.006-.017-.198-.019-.218Z" fill="#000">
          </path>
          <path d="M27.459 24.11c-.017-.008-.039.01-.045.02a.566.566 0 0 0-.07.268.808.808 0 0 0 .12-.198c.018-.044.01-.083-.005-.09Zm.498.025-.001.017a1.046 1.046 0 0 1-.122.234 1.391 1.391 0 0 1-.17.202.64.64 0 0 1-.094.073.284.284 0 0 1-.197.042.177.177 0 0 1-.132-.103.35.35 0 0 1-.03-.1.71.71 0 0 1 .04-.306c.052-.168.15-.21.197-.223.032-.008.087.006.117.068a.215.215 0 0 1 .018.135.66.66 0 0 1-.075.16c-.03.05-.08.101-.145.178.005.013.038.072.097.073.095.001.227-.138.325-.292.12-.192.1-.24.1-.24.021-.024.04-.038.054-.04.008-.003.01.105.013.11a.03.03 0 0 1 .005.012Z" fill="#000">
          </path>
          <path d="M28.66 24.223a.11.11 0 0 1-.006.049.223.223 0 0 1-.03.061.256.256 0 0 1-.055.058.215.215 0 0 1-.08.037.139.139 0 0 1-.071 0 .197.197 0 0 1-.066-.033.233.233 0 0 1-.053-.055.181.181 0 0 1-.03-.067c-.006.021-.096.295-.248.32-.083.014-.134-.029-.155-.094a.444.444 0 0 1-.018-.113 2.474 2.474 0 0 1 .027-.27.297.297 0 0 0 .003-.07.062.062 0 0 1 .01-.018.207.207 0 0 1 .037-.038.046.046 0 0 1 .016-.01.045.045 0 0 1 .024.002.093.093 0 0 1 .043.03.047.047 0 0 1 .01.017.116.116 0 0 1 0 .033c-.002.015-.045.272-.046.289-.005.059.007.122.04.118.06-.007.097-.036.196-.297a.32.32 0 0 0 .012-.047l.007-.05.008-.049a.212.212 0 0 1 .012-.043.106.106 0 0 1 .02-.032.068.068 0 0 1 .035-.02.067.067 0 0 1 .034-.001.041.041 0 0 1 .02.012.054.054 0 0 1 .011.02.209.209 0 0 1 .005.021V24a1.026 1.026 0 0 1-.01.053.481.481 0 0 0-.005.072c0 .012.001.025.004.037.004.024.03.158.097.173a.098.098 0 0 0 .088-.03.377.377 0 0 0 .043-.054l.008-.011a.108.108 0 0 1 .022-.024.035.035 0 0 1 .014-.007c.004-.001.01 0 .016.003s.01.007.01.012Zm-18.11 2.533.12.687-.82.144-.12-.687c-.798.063-1.417-.124-1.912-.465l.501-1.093a2.27 2.27 0 0 0 1.699.386c.428-.076.668-.313.626-.554-.05-.287-.396-.343-.94-.364-.835-.024-2.01-.035-2.221-1.228-.135-.763.323-1.537 1.337-1.84l-.126-.71.82-.145.127.718a2.89 2.89 0 0 1 1.649.402l-.531 1.051a2.279 2.279 0 0 0-1.482-.276c-.42.075-.553.277-.514.496.046.264.366.302.931.311.844.03 2.01.074 2.21 1.214.16.907-.306 1.635-1.354 1.953Zm4.507-.796.121.688-.82.145-.121-.688c-.797.063-1.416-.123-1.91-.465l.5-1.093a2.27 2.27 0 0 0 1.698.386c.429-.075.67-.312.627-.554-.051-.287-.396-.343-.94-.364-.836-.024-2.011-.035-2.221-1.228-.135-.763.323-1.537 1.336-1.84l-.125-.71.82-.145.127.718a2.89 2.89 0 0 1 1.648.402l-.53 1.052a2.28 2.28 0 0 0-1.482-.276c-.421.074-.553.276-.514.495.046.264.365.302.93.311.844.03 2.01.074 2.211 1.215.16.906-.306 1.634-1.355 1.952Z" fill="#000">
          </path>
          <path d="m29.152 18.48.059-.01-.434-2.46c-.172-.976-1.095-1.637-2.05-1.469L16.76 16.3l.017.096a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.132.132 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.152l.031.179a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.152l.031.179a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.152l.032.178a.131.131 0 0 1 .15.109l.04.22a.131.131 0 0 1-.106.152l.032.179a.131.131 0 0 1 .15.107l.04.22a.131.131 0 0 1-.105.153l.03.178a.131.131 0 0 1 .152.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.153l.032.178a.131.131 0 0 1 .15.108l.017.096 9.967-1.757c.956-.168 1.597-1.105 1.425-2.082l-.434-2.46-.058.012c-.909.16-1.779-.463-1.942-1.392-.164-.929.44-1.813 1.348-1.974Z" fill="#7D1DD0">
          </path>
          <path d="M18.647 27.748a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.152l-.031-.179a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.151-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.03-.178a.131.131 0 0 1-.152-.108l-.038-.22a.131.131 0 0 1 .104-.153l-.031-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.039-.218a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.03-.178a.131.131 0 0 1-.152-.108l-.017-.096L6.537 18.1c-.955.169-1.596 1.106-1.424 2.082l.434 2.46c.02-.004.04-.009.062-.012.909-.16 1.778.462 1.942 1.391.164.93-.44 1.812-1.35 1.972l-.062.01.434 2.46c.172.977 1.095 1.638 2.05 1.47l9.968-1.758-.017-.096a.131.131 0 0 1 .104-.153l-.03-.179Z" fill="#fff">
          </path>
          <path d="m24.014 23.363.103.585-.699.123-.103-.585c-.678.054-1.205-.105-1.626-.396l.426-.93c.363.255.873.43 1.446.329.365-.065.57-.266.533-.472-.043-.244-.337-.292-.8-.31-.711-.02-1.712-.03-1.89-1.045-.115-.65.274-1.308 1.137-1.566l-.106-.604.698-.123.108.61a2.46 2.46 0 0 1 1.402.343l-.451.895a1.94 1.94 0 0 0-1.261-.235c-.359.063-.471.235-.438.421.04.226.311.257.792.265.718.026 1.71.063 1.882 1.034.136.771-.26 1.391-1.154 1.661Z" fill="#FFC209">
          </path>
          <path d="M27.567 24.458c.002-.003.005-.005.007-.005.004-.001.008.002.009.007 0 .003 0 .006-.003.01a.813.813 0 0 0-.094.551.803.803 0 0 0 .277.483.014.014 0 0 1 .005.008c.001.005-.001.009-.005.01-.003 0-.006 0-.01-.003l-.538-.373a.098.098 0 0 1-.027-.153l.379-.535Zm.346-.1c-.18.032-.204.304-.15.614.055.31.17.555.35.523.108-.019.189-.1.18-.153a.046.046 0 0 0-.02-.03c-.06-.041-.089-.088-.097-.132-.015-.085.046-.161.112-.173.091-.016.158.048.175.143a.405.405 0 0 1-.039.239.013.013 0 0 0 0 .008c0 .005.003.008.008.007.002 0 .005-.002.007-.006l.38-.534a.098.098 0 0 0-.028-.153l-.539-.373c-.003-.003-.006-.004-.009-.003-.004 0-.006.005-.005.01a.01.01 0 0 0 .003.007.407.407 0 0 1 .119.211c.016.095-.025.178-.116.195a.15.15 0 0 1-.164-.124c-.008-.045.003-.099.045-.158a.046.046 0 0 0 .008-.035c-.01-.054-.113-.102-.22-.083Zm-1.271-.263c.002-.058.006-.17.005-.231a.272.272 0 0 0-.029-.111c-.008-.017.007-.03.018-.039a.133.133 0 0 1 .046-.025c.054-.016.085.02.099.092 0 .007.005.008.007.002a.845.845 0 0 1 .02-.04.17.17 0 0 1 .114-.091c.02-.004.037 0 .052.01.037.027.054.085.06.109.004.013.019.072.03.123.01.039.027.037.035.01.007-.023.082-.21.093-.232a.51.51 0 0 1 .052-.08.1.1 0 0 1 .053-.032.088.088 0 0 1 .057.006c.014.007.04.026.067.103a1.4 1.4 0 0 0 .09.209c.017.026.04.038.055.036.07-.006.135-.073.172-.105.002 0 .012.001.016-.002a.148.148 0 0 1 .026-.017.03.03 0 0 1 .01-.004h.01a.041.041 0 0 1 .022.015.025.025 0 0 1 .006.013c0 .006 0 .014-.004.023a.264.264 0 0 1-.031.056c-.006.009-.007.004-.013.01a.565.565 0 0 1-.198.133c-.056.019-.12.018-.16-.036-.045-.062-.086-.173-.115-.24-.005-.009-.022.02-.036.056a7.72 7.72 0 0 1-.123.282.19.19 0 0 1-.032.046.066.066 0 0 1-.035.02.095.095 0 0 1-.048-.001.067.067 0 0 1-.033-.028 1.07 1.07 0 0 1-.044-.156.842.842 0 0 0-.025-.103c-.008-.025-.017-.034-.024-.034-.007 0-.023.027-.035.053-.007.016-.104.364-.106.375-.005.02-.017.046-.05.047a.354.354 0 0 1-.055-.004c-.043-.006-.018-.198-.019-.218Z" fill="#fff">
          </path>
          <path d="M27.934 23.451c-.016-.007-.038.01-.044.02a.566.566 0 0 0-.07.268.804.804 0 0 0 .12-.198c.018-.044.01-.083-.006-.09Zm.5.026a.05.05 0 0 1-.002.016 1.018 1.018 0 0 1-.122.234 1.409 1.409 0 0 1-.17.203.646.646 0 0 1-.094.073.284.284 0 0 1-.197.042.177.177 0 0 1-.132-.104.35.35 0 0 1-.03-.1.709.709 0 0 1 .04-.306c.052-.167.15-.21.197-.222.031-.008.087.006.117.067a.215.215 0 0 1 .017.136.66.66 0 0 1-.075.16c-.03.049-.08.1-.144.178.005.012.038.071.097.072.095.002.227-.137.325-.292.12-.191.1-.24.1-.24.021-.024.04-.038.054-.04.008-.002.01.106.013.11a.03.03 0 0 1 .005.013Z" fill="#fff">
          </path>
          <path d="M29.135 23.564c.002.013 0 .03-.005.05a.252.252 0 0 1-.085.119.213.213 0 0 1-.08.037.138.138 0 0 1-.071-.001.2.2 0 0 1-.066-.033.236.236 0 0 1-.053-.054.18.18 0 0 1-.03-.067c-.006.02-.096.294-.248.32-.083.014-.134-.03-.155-.094a.441.441 0 0 1-.018-.113 2.474 2.474 0 0 1 .027-.27.287.287 0 0 0 .002-.07.064.064 0 0 1 .01-.019.196.196 0 0 1 .038-.038.05.05 0 0 1 .016-.01.044.044 0 0 1 .024.002.093.093 0 0 1 .043.03.046.046 0 0 1 .01.018.112.112 0 0 1 0 .033 12.38 12.38 0 0 0-.046.288c-.005.06.007.122.04.119.06-.008.097-.037.196-.298a.316.316 0 0 0 .012-.047 1.709 1.709 0 0 0 .015-.098.21.21 0 0 1 .012-.043.108.108 0 0 1 .02-.033.068.068 0 0 1 .035-.02.068.068 0 0 1 .034 0 .042.042 0 0 1 .02.012.055.055 0 0 1 .011.02.183.183 0 0 1 .005.02v.016a1.122 1.122 0 0 1-.01.053.488.488 0 0 0-.005.072.15.15 0 0 0 .004.037c.004.024.03.159.097.173a.098.098 0 0 0 .088-.029c.013-.013.029-.035.043-.054l.008-.012a.108.108 0 0 1 .022-.024.035.035 0 0 1 .013-.007c.005 0 .01 0 .017.003.006.004.01.007.01.012Z" fill="#fff">
          </path>
          <path d="m11.025 26.097.122.687-.82.145-.122-.687c-.796.062-1.416-.124-1.91-.466l.5-1.092a2.27 2.27 0 0 0 1.699.386c.428-.076.669-.313.626-.555-.05-.287-.396-.343-.94-.364-.835-.024-2.01-.035-2.221-1.228-.135-.763.323-1.537 1.337-1.84l-.126-.71.82-.145.127.718a2.89 2.89 0 0 1 1.648.402l-.53 1.052a2.279 2.279 0 0 0-1.482-.276c-.42.074-.553.277-.514.495.046.265.366.302.931.311.844.03 2.01.074 2.21 1.215.16.906-.306 1.635-1.355 1.952Zm4.508-.795.121.688-.82.144-.121-.687c-.797.063-1.416-.124-1.91-.465l.5-1.093a2.27 2.27 0 0 0 1.698.386c.429-.076.67-.313.627-.555-.051-.287-.396-.343-.94-.363-.836-.024-2.011-.035-2.222-1.229-.134-.763.324-1.536 1.337-1.84l-.125-.71.82-.144.127.717a2.89 2.89 0 0 1 1.648.403l-.53 1.051a2.28 2.28 0 0 0-1.482-.276c-.421.074-.553.277-.514.496.046.264.365.301.93.31.844.031 2.01.075 2.211 1.215.16.906-.306 1.635-1.355 1.952Z" fill="#7D1DD0">
          </path>
          <path d="M15.714 12.967 9.048 16.8c-.905.52-1.589 1.029-1.528 1.137l.21.365.472.819c.437-.252.82-.493 1.105-.692.272-.19.725-.452 1.026-.59.303-.138.72-.358 1.157-.608.438-.253.82-.494 1.108-.694.272-.19.725-.451 1.025-.59.303-.137.72-.357 1.157-.608.439-.252.821-.494 1.108-.694a8.16 8.16 0 0 1 1.026-.59c.303-.138.72-.357 1.157-.608l.073-.043-.21-.364-.26-.454-.21-.364c-.061-.109-.845.226-1.75.746Z" fill="#FFC209">
          </path>
          <path d="M9.541 2.231 2.875 6.063a1.89 1.89 0 0 0-.695 2.58l5.732 9.972a2.16 2.16 0 0 0 .924-1.008 1.04 1.04 0 0 1 1.026-.59c.417.062.9-.04 1.338-.292.438-.252.755-.609.927-1.009a1.04 1.04 0 0 1 1.026-.59c.416.062.9-.042 1.337-.293.438-.252.755-.608.927-1.008.163-.38.617-.64 1.027-.59.417.061.9-.042 1.336-.294.025-.014.049-.03.073-.045l-5.73-9.968a1.891 1.891 0 0 0-2.582-.697Z" fill="#7D1DD0">
          </path>
          <path d="M16.705 13.691c-.41-.05-.862.211-1.025.59-.172.4-.49.758-.927 1.008-.438.252-.92.355-1.338.294-.41-.05-.861.21-1.026.59-.172.4-.489.757-.927 1.007-.437.252-.92.356-1.337.294-.41-.05-.863.211-1.026.59a2.157 2.157 0 0 1-.925 1.006l1.091 1.9a1.892 1.892 0 0 0 2.582.698l6.666-3.832a1.89 1.89 0 0 0 .696-2.581l-1.093-1.902-.072.045c-.438.251-.921.354-1.339.293Z" fill="#A56CDF">
          </path>
          <path d="M10.467 7.515a.408.408 0 0 0-.447.36l-.633 5.951a.403.403 0 0 0 .566.413.41.41 0 0 0 .239-.327l.634-5.95a.408.408 0 0 0-.36-.447ZM9.034 10.08a1.33 1.33 0 1 0-2.431 1.077 1.33 1.33 0 0 0 2.431-1.076Zm-1.692.75a.518.518 0 0 1 .265-.686.518.518 0 0 1 .686.266.517.517 0 0 1-.266.683.517.517 0 0 1-.685-.263Zm4.548-.755a1.332 1.332 0 0 0-.681 1.753 1.334 1.334 0 0 0 1.756.678c.67-.297.973-1.08.68-1.753a1.335 1.335 0 0 0-1.756-.678Zm1.012 1.005a.52.52 0 1 1-.95.421.52.52 0 0 1 .95-.421Z" fill="#FFC209">
          </path>
          <path d="M19.37 20.012a7.484 7.484 0 1 0 0-14.969 7.484 7.484 0 0 0 0 14.97Z" fill="#FFE14D">
          </path>
          <path d="M26.854 12.528c0-4.127-3.358-7.485-7.485-7.485v14.97c4.127 0 7.485-3.358 7.485-7.485Z" fill="#FB3">
          </path>
          <path d="M19.37 18.228a5.708 5.708 0 0 1-5.7-5.7 5.708 5.708 0 0 1 5.7-5.702 5.708 5.708 0 0 1 5.701 5.701 5.707 5.707 0 0 1-5.7 5.701Z" fill="#FB3">
          </path>
          <path d="M25.071 12.527c0-3.143-2.557-5.7-5.7-5.7v11.401c3.143 0 5.7-2.557 5.7-5.7Z" fill="#E68A2E">
          </path>
          <path clip-rule="evenodd" d="M17.798 10.053c.014-.014.028-.02.04-.02.02 0 .035.018.035.04a.063.063 0 0 1-.02.042c-.525.639-.907 1.385-.907 2.42s.382 1.767.907 2.406c.013.012.02.027.02.04 0 .023-.014.042-.035.042-.012 0-.026-.006-.04-.02l-2.237-2.117c-.112-.094-.183-.202-.183-.358 0-.156.071-.265.183-.358l2.237-2.117Zm1.728-.02c-.83 0-1.154 1.142-1.154 2.502 0 1.361.324 2.488 1.154 2.488.498 0 .924-.283.925-.516 0-.05-.02-.1-.064-.142-.236-.222-.328-.443-.33-.638 0-.372.333-.651.64-.651.422 0 .672.323.672.74 0 .395-.175.724-.363.988a.063.063 0 0 0-.01.033c0 .02.012.038.03.038.012 0 .026-.006.04-.02l2.121-1.99c.107-.088.174-.19.174-.337a.414.414 0 0 0-.174-.336l-2.12-1.99c-.015-.014-.029-.02-.04-.02-.02 0-.032.017-.032.037 0 .01.004.023.011.034.188.263.363.592.363.987 0 .418-.25.74-.673.74a.666.666 0 0 1-.639-.65c.002-.196.094-.417.33-.638a.196.196 0 0 0 .064-.142c-.001-.233-.427-.517-.925-.517Z" fill="#FFE14D" fill-rule="evenodd">
          </path>
          <path d="M16.196 17.207a.131.131 0 0 0 .105-.154l-.017-.096L26.25 15.2c.955-.169 1.878.493 2.05 1.47l.434 2.459c-.02.003-.04.005-.059.009-.909.16-1.512 1.045-1.348 1.974.163.929 1.033 1.552 1.942 1.392l.058-.012.434 2.46c.172.976-.47 1.913-1.425 2.082L18.37 28.79l-.017-.096a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.04-.22a.131.131 0 0 0-.15-.108l-.031-.178a.131.131 0 0 0 .104-.153l-.038-.22a.131.131 0 0 0-.151-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.038-.22a.131.131 0 0 0-.151-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .104-.153l-.038-.22a.131.131 0 0 0-.151-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.038-.22a.131.131 0 0 0-.151-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .104-.153l-.038-.22a.131.131 0 0 0-.151-.108l-.031-.178a.131.131 0 0 0 .104-.153l-.038-.22a.131.131 0 0 0-.151-.107m-.264-1.496.031.178m-.031-.178a.132.132 0 0 1-.15-.109l-.018-.096-9.967 1.758c-.955.168-1.596 1.105-1.424 2.082l.434 2.46c.02-.005.04-.01.062-.013.909-.16 1.778.463 1.942 1.392.164.929-.44 1.812-1.35 1.972l-.062.01.434 2.46c.172.976 1.095 1.637 2.05 1.469l9.967-1.758-.016-.096a.131.131 0 0 1 .104-.153l-.031-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.152l-.032-.179a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.15-.109l-.04-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.039-.219a.131.131 0 0 1 .105-.152m-.233-1.318a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.152m-.085-.48a.131.131 0 0 0-.104.153l.038.22c.013.071.08.12.151.108m0 0 .032.178m0 0a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.152m-.084-.48a.131.131 0 0 0-.105.152l.038.22c.013.072.08.12.151.108m0 0 .032.179m.212-2.155a.131.131 0 0 0 .105-.153l-.017-.096 9.967-1.758c.955-.168 1.878.493 2.05 1.47l.434 2.46-.059.008c-.909.16-1.512 1.045-1.348 1.974.163.93 1.033 1.552 1.942 1.392.02-.003.039-.008.058-.012l.434 2.46c.172.977-.47 1.914-1.425 2.082l-9.966 1.758-.018-.097a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.04-.22a.131.131 0 0 0-.15-.108l-.031-.178a.131.131 0 0 0 .105-.153l-.04-.22a.131.131 0 0 0-.15-.108l-.031-.178a.131.131 0 0 0 .104-.153l-.038-.22a.131.131 0 0 0-.151-.107l-.032-.179a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.107l-.032-.178a.131.131 0 0 0 .105-.154l-.039-.22a.131.131 0 0 0-.15-.107l-.032-.178a.131.131 0 0 0 .105-.154l-.04-.22a.131.131 0 0 0-.15-.107l-.031-.178a.131.131 0 0 0 .104-.154l-.038-.22a.131.131 0 0 0-.151-.107l-.032-.178a.131.131 0 0 0 .105-.154l-.039-.22a.131.131 0 0 0-.15-.107l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.039-.22a.131.131 0 0 0-.15-.108l-.032-.178a.131.131 0 0 0 .105-.153l-.04-.22a.132.132 0 0 0-.15-.108l-.031-.178a.131.131 0 0 0 .104-.153l-.038-.22a.131.131 0 0 0-.151-.108m-.264-1.496.031.178m-.03-.178a.131.131 0 0 1-.152-.108l-.017-.096L6.537 18.1c-.955.169-1.596 1.106-1.424 2.082l.434 2.46c.02-.004.04-.009.062-.012.909-.16 1.778.462 1.942 1.391.164.93-.44 1.812-1.35 1.972l-.062.01.434 2.46c.172.977 1.095 1.638 2.05 1.47l9.968-1.758-.017-.096a.131.131 0 0 1 .104-.154l-.03-.178a.131.131 0 0 1-.152-.108l-.038-.22a.131.131 0 0 1 .104-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.152l-.031-.179a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.151-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.03-.178a.131.131 0 0 1-.152-.108l-.038-.22a.131.131 0 0 1 .104-.153l-.031-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.039-.218a.131.131 0 0 1 .105-.153m-.233-1.318a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153m-.085-.48a.131.131 0 0 0-.104.152l.038.22c.013.072.08.12.151.108m0 0 .032.178m0 0a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.153m-.084-.481a.131.131 0 0 0-.105.153l.039.22a.13.13 0 0 0 .15.108m0 0 .032.178m9.918-5.516a7.484 7.484 0 0 1-7.485 7.484m7.485-7.484a7.484 7.484 0 0 0-7.485-7.485m7.485 7.485c0-4.127-3.358-7.485-7.485-7.485m7.485 7.485c0 4.127-3.358 7.484-7.485 7.484m0 0a7.484 7.484 0 0 1 0-14.969m0 14.97V5.042m.001 13.185a5.708 5.708 0 0 1-5.7-5.7 5.708 5.708 0 0 1 5.7-5.702m0 11.402a5.707 5.707 0 0 0 5.701-5.7 5.708 5.708 0 0 0-5.7-5.702m0 11.402V6.826m4.167 17.196.103.585-.699.123-.103-.585c-.678.053-1.205-.106-1.626-.396l.426-.93c.363.254.873.43 1.446.328.365-.064.57-.266.533-.472-.043-.244-.337-.291-.8-.31-.711-.02-1.712-.029-1.89-1.044-.115-.65.274-1.308 1.137-1.567l-.107-.604.699-.123.107.61c.515-.024.997.097 1.403.343l-.452.895a1.94 1.94 0 0 0-1.26-.235c-.359.063-.471.235-.438.422.04.225.31.257.792.264.718.026 1.71.063 1.882 1.034.136.772-.26 1.392-1.153 1.662Zm3.553 1.095c.002-.004.005-.005.007-.006.004 0 .008.003.009.008 0 .003 0 .006-.003.01a.813.813 0 0 0-.094.55.8.8 0 0 0 .277.483.015.015 0 0 1 .005.008c.001.005-.001.01-.005.01-.003 0-.006 0-.01-.002l-.538-.373a.098.098 0 0 1-.027-.153l.379-.535Zm.346-.1c-.18.031-.204.304-.15.614.055.31.17.554.35.523.108-.02.189-.1.18-.153a.046.046 0 0 0-.02-.03c-.06-.042-.089-.088-.097-.133-.015-.085.046-.16.112-.172.091-.017.158.047.175.142a.406.406 0 0 1-.039.24.013.013 0 0 0 0 .008c0 .004.004.008.008.007.002 0 .005-.002.007-.006l.38-.535a.099.099 0 0 0-.027-.153l-.54-.373-.009-.003c-.004.001-.006.005-.005.01a.01.01 0 0 0 .003.007.407.407 0 0 1 .119.212c.016.095-.024.178-.116.194-.066.012-.15-.039-.164-.124-.008-.044.003-.098.045-.158a.046.046 0 0 0 .009-.035c-.01-.053-.114-.102-.221-.083Zm-1.27-.264c0-.057.005-.169.004-.23a.27.27 0 0 0-.029-.111c-.008-.018.007-.03.018-.039a.13.13 0 0 1 .046-.025c.054-.017.085.02.099.091 0 .007.005.008.007.003a.79.79 0 0 1 .02-.04.17.17 0 0 1 .114-.092c.02-.004.037 0 .052.011.037.026.054.085.06.108.004.013.019.073.03.124.01.039.027.037.035.009.007-.023.082-.21.093-.231a.498.498 0 0 1 .052-.08.1.1 0 0 1 .053-.033.088.088 0 0 1 .057.006c.014.007.04.027.067.104.026.075.072.182.09.208.017.027.04.038.055.037.07-.006.135-.074.172-.105.002-.001.012 0 .016-.002a.148.148 0 0 1 .013-.01l.014-.008a.033.033 0 0 1 .01-.004h.01a.041.041 0 0 1 .021.015.026.026 0 0 1 .006.013c0 .006 0 .014-.004.023a.263.263 0 0 1-.031.056c-.006.01-.007.004-.013.01a.565.565 0 0 1-.197.134c-.056.019-.12.018-.16-.036-.046-.062-.087-.174-.116-.24-.005-.01-.022.02-.036.055-.014.035-.1.238-.123.282a.192.192 0 0 1-.032.046.065.065 0 0 1-.035.02.094.094 0 0 1-.047 0 .066.066 0 0 1-.034-.029 1.06 1.06 0 0 1-.044-.156.821.821 0 0 0-.025-.103c-.007-.024-.017-.033-.024-.034-.007 0-.023.027-.035.054a16.57 16.57 0 0 0-.106.375c-.005.02-.017.046-.05.047a.367.367 0 0 1-.055-.005c-.043-.006-.017-.198-.019-.218Zm1.291-.643c-.015-.008-.038.01-.044.02a.566.566 0 0 0-.07.268.808.808 0 0 0 .12-.198c.018-.044.01-.083-.005-.09Zm.5.025c0 .004 0 .01-.002.017a1.046 1.046 0 0 1-.122.234 1.391 1.391 0 0 1-.17.202.64.64 0 0 1-.094.073.284.284 0 0 1-.197.042.177.177 0 0 1-.132-.103.35.35 0 0 1-.03-.1.71.71 0 0 1 .04-.306c.052-.168.15-.21.197-.223.032-.008.087.006.117.068a.215.215 0 0 1 .018.135.66.66 0 0 1-.075.16c-.03.05-.08.101-.145.178.005.013.038.072.097.073.095.001.227-.138.325-.292.12-.192.1-.24.1-.24.021-.024.04-.038.054-.04.008-.003.01.105.013.11a.03.03 0 0 1 .005.012Zm.701.088a.11.11 0 0 1-.005.049.223.223 0 0 1-.03.061.256.256 0 0 1-.055.058.215.215 0 0 1-.08.037.139.139 0 0 1-.071 0 .197.197 0 0 1-.066-.033.233.233 0 0 1-.053-.055.181.181 0 0 1-.03-.067c-.006.021-.096.295-.248.32-.083.014-.134-.029-.155-.094a.444.444 0 0 1-.018-.113 2.474 2.474 0 0 1 .027-.27.297.297 0 0 0 .003-.07.062.062 0 0 1 .01-.018.207.207 0 0 1 .037-.038.046.046 0 0 1 .016-.01.045.045 0 0 1 .024.002.093.093 0 0 1 .043.03.045.045 0 0 1 .01.017.112.112 0 0 1 0 .033c-.002.015-.045.272-.046.289-.005.059.007.122.04.118.06-.007.097-.036.196-.297a.32.32 0 0 0 .012-.047l.007-.05.008-.049a.212.212 0 0 1 .012-.043.106.106 0 0 1 .02-.032.068.068 0 0 1 .035-.02.067.067 0 0 1 .034-.001.041.041 0 0 1 .02.012.054.054 0 0 1 .011.02.209.209 0 0 1 .005.021V24a1.026 1.026 0 0 1-.01.053.481.481 0 0 0-.005.072c0 .012.001.025.004.037.004.024.03.158.097.173a.098.098 0 0 0 .088-.03.377.377 0 0 0 .043-.054l.008-.011a.108.108 0 0 1 .022-.024.035.035 0 0 1 .014-.007c.004-.001.01 0 .016.003s.01.007.01.012Zm-18.11 2.533.122.687-.82.144-.122-.687c-.797.063-1.416-.124-1.91-.465l.5-1.093a2.27 2.27 0 0 0 1.699.386c.428-.076.668-.313.626-.554-.05-.287-.396-.343-.94-.364-.835-.024-2.01-.035-2.221-1.228-.135-.763.323-1.537 1.337-1.84l-.126-.71.82-.145.127.718a2.89 2.89 0 0 1 1.649.402l-.531 1.051a2.279 2.279 0 0 0-1.482-.276c-.42.075-.553.277-.514.496.046.264.366.302.931.311.844.03 2.01.074 2.21 1.214.16.907-.306 1.635-1.354 1.953Zm4.508-.795.121.687-.82.145-.121-.688c-.797.063-1.416-.123-1.91-.465l.5-1.093a2.27 2.27 0 0 0 1.698.386c.429-.075.67-.312.627-.554-.051-.287-.396-.343-.94-.364-.836-.024-2.011-.035-2.221-1.228-.135-.763.323-1.537 1.336-1.84l-.125-.71.82-.145.127.718a2.89 2.89 0 0 1 1.648.402l-.53 1.052a2.28 2.28 0 0 0-1.482-.276c-.421.074-.553.276-.514.495.046.264.365.302.93.311.844.03 2.01.074 2.211 1.215.16.906-.306 1.634-1.355 1.952Zm8.957-2.598.103.585-.699.123-.103-.585c-.678.054-1.205-.105-1.626-.396l.426-.93c.363.255.873.43 1.446.329.365-.065.57-.266.533-.472-.043-.244-.337-.292-.8-.31-.711-.02-1.712-.03-1.89-1.045-.115-.65.274-1.308 1.137-1.566l-.106-.604.698-.123.108.61a2.46 2.46 0 0 1 1.402.343l-.451.895a1.94 1.94 0 0 0-1.261-.235c-.359.063-.471.235-.438.421.04.226.311.257.792.265.718.026 1.71.063 1.882 1.034.136.771-.26 1.391-1.154 1.661Zm3.553 1.095c.002-.003.005-.005.007-.005.004-.001.008.002.009.007 0 .003 0 .006-.003.01a.813.813 0 0 0-.094.551.803.803 0 0 0 .277.483.014.014 0 0 1 .005.008c.001.005-.001.009-.005.01-.003 0-.006 0-.01-.003l-.538-.373a.098.098 0 0 1-.051-.07.098.098 0 0 1 .024-.083l.379-.535Zm.346-.1c-.18.032-.204.304-.15.614.055.31.17.555.35.523.108-.019.189-.1.18-.153a.046.046 0 0 0-.02-.03c-.06-.041-.089-.088-.097-.132-.015-.085.046-.161.112-.173.091-.016.158.048.175.143a.405.405 0 0 1-.039.239.013.013 0 0 0 0 .008c0 .005.003.008.008.007.002 0 .005-.002.007-.006l.38-.534a.098.098 0 0 0-.028-.153l-.539-.373c-.003-.003-.006-.004-.009-.003-.004 0-.006.005-.005.01a.01.01 0 0 0 .003.007.407.407 0 0 1 .119.211c.016.095-.025.178-.116.195a.15.15 0 0 1-.164-.124c-.008-.045.003-.099.045-.158a.046.046 0 0 0 .008-.035c-.01-.054-.113-.102-.22-.083Zm-1.271-.264c.002-.057.006-.168.005-.23a.272.272 0 0 0-.029-.111c-.008-.017.007-.03.018-.039a.133.133 0 0 1 .046-.025c.054-.016.085.02.099.092 0 .007.005.008.007.002a.845.845 0 0 1 .02-.04.17.17 0 0 1 .114-.091c.02-.004.037 0 .052.01.037.027.054.085.06.109.004.013.019.072.03.123.01.039.027.037.035.01.007-.023.082-.21.093-.232a.51.51 0 0 1 .052-.08.1.1 0 0 1 .053-.032.088.088 0 0 1 .057.006c.014.007.04.026.067.103a1.4 1.4 0 0 0 .09.209c.017.026.04.038.055.036.07-.006.135-.073.172-.105.002 0 .012.001.016-.002a.148.148 0 0 1 .026-.017.03.03 0 0 1 .01-.004h.01a.041.041 0 0 1 .022.015.025.025 0 0 1 .006.013c0 .006 0 .014-.004.023a.264.264 0 0 1-.031.056c-.006.009-.007.004-.013.01a.565.565 0 0 1-.198.133c-.056.019-.12.018-.16-.036-.045-.062-.086-.173-.115-.24-.005-.009-.022.02-.036.056a7.72 7.72 0 0 1-.123.282.19.19 0 0 1-.032.046.066.066 0 0 1-.035.02.095.095 0 0 1-.048-.001.067.067 0 0 1-.033-.028 1.07 1.07 0 0 1-.044-.156.842.842 0 0 0-.025-.103c-.008-.025-.017-.034-.024-.034-.007 0-.023.027-.035.053-.007.016-.104.364-.106.375-.005.02-.017.046-.05.047a.354.354 0 0 1-.055-.004c-.043-.006-.018-.198-.019-.218Zm1.292-.643c-.016-.007-.038.01-.044.02a.566.566 0 0 0-.07.268.804.804 0 0 0 .12-.198c.018-.044.01-.083-.006-.09Zm.5.026a.05.05 0 0 1-.002.016 1.018 1.018 0 0 1-.122.234 1.409 1.409 0 0 1-.17.203.646.646 0 0 1-.094.073.284.284 0 0 1-.197.042.177.177 0 0 1-.132-.104.35.35 0 0 1-.03-.1.709.709 0 0 1 .04-.306c.052-.167.15-.21.197-.222.031-.008.087.006.117.067a.215.215 0 0 1 .017.136.66.66 0 0 1-.075.16c-.03.049-.08.1-.144.178.005.012.038.071.097.072.095.002.227-.137.325-.292.12-.191.1-.24.1-.24.021-.024.04-.038.054-.04.008-.002.01.106.013.11a.03.03 0 0 1 .005.013Zm.701.087c.002.013 0 .03-.005.05a.252.252 0 0 1-.085.119.213.213 0 0 1-.08.037.138.138 0 0 1-.071-.001.2.2 0 0 1-.066-.033.236.236 0 0 1-.053-.054.18.18 0 0 1-.03-.067c-.006.02-.096.294-.248.32-.083.014-.134-.03-.155-.094a.441.441 0 0 1-.018-.113 2.474 2.474 0 0 1 .027-.27.287.287 0 0 0 .002-.07.064.064 0 0 1 .01-.019.196.196 0 0 1 .038-.038.05.05 0 0 1 .016-.01.044.044 0 0 1 .024.002.093.093 0 0 1 .043.03.046.046 0 0 1 .01.018.112.112 0 0 1 0 .033 12.38 12.38 0 0 0-.046.288c-.005.06.007.122.04.119.06-.008.097-.037.196-.298a.316.316 0 0 0 .012-.047 1.709 1.709 0 0 0 .015-.098.21.21 0 0 1 .012-.043.108.108 0 0 1 .02-.033.068.068 0 0 1 .035-.02.068.068 0 0 1 .034 0 .042.042 0 0 1 .02.012.055.055 0 0 1 .011.02.183.183 0 0 1 .005.02v.016a1.122 1.122 0 0 1-.01.053.488.488 0 0 0-.005.072.15.15 0 0 0 .004.037c.004.024.03.159.097.173a.098.098 0 0 0 .088-.029c.013-.013.029-.035.043-.054l.008-.012a.108.108 0 0 1 .022-.024.035.035 0 0 1 .013-.007c.005 0 .01 0 .017.003.006.004.01.007.01.012Zm-18.11 2.533.122.687-.82.145-.122-.687c-.796.062-1.416-.124-1.91-.466l.5-1.092a2.27 2.27 0 0 0 1.699.386c.428-.076.669-.313.626-.555-.05-.287-.396-.343-.94-.364-.835-.024-2.01-.035-2.221-1.228-.135-.763.323-1.537 1.337-1.84l-.126-.71.82-.145.127.718a2.89 2.89 0 0 1 1.648.402l-.53 1.052a2.279 2.279 0 0 0-1.482-.276c-.42.074-.553.277-.514.495.046.265.366.302.931.311.844.03 2.01.074 2.21 1.215.16.906-.306 1.635-1.355 1.952Zm4.508-.795.121.688-.82.144-.121-.687c-.797.063-1.416-.124-1.91-.465l.5-1.093a2.27 2.27 0 0 0 1.698.386c.429-.076.67-.313.627-.555-.051-.287-.396-.343-.94-.363-.836-.024-2.011-.035-2.222-1.229-.134-.763.324-1.536 1.337-1.84l-.125-.71.82-.144.127.717a2.89 2.89 0 0 1 1.648.403l-.53 1.051a2.28 2.28 0 0 0-1.482-.276c-.421.074-.553.277-.514.496.046.264.365.301.93.31.844.031 2.01.075 2.211 1.215.16.906-.306 1.635-1.355 1.952Zm.181-12.335L9.048 16.8c-.905.52-1.589 1.029-1.528 1.137l.21.365.472.819c.437-.252.82-.493 1.105-.692.272-.19.725-.452 1.026-.59.303-.138.72-.358 1.157-.608.438-.253.82-.494 1.108-.694.272-.19.725-.451 1.025-.59.303-.137.72-.357 1.157-.608.439-.252.821-.494 1.108-.694a8.16 8.16 0 0 1 1.026-.59c.303-.138.72-.357 1.157-.608l.073-.043-.21-.364-.26-.454-.21-.364c-.061-.109-.845.226-1.75.746ZM9.541 2.231 2.875 6.063a1.89 1.89 0 0 0-.695 2.58l5.732 9.972a2.16 2.16 0 0 0 .924-1.008 1.04 1.04 0 0 1 1.026-.59c.417.062.9-.04 1.338-.292.438-.252.755-.609.927-1.009a1.04 1.04 0 0 1 1.026-.59c.416.062.9-.042 1.337-.293.438-.252.755-.608.927-1.008.163-.38.617-.64 1.027-.59.417.061.9-.042 1.336-.294.025-.014.049-.03.073-.045l-5.73-9.968a1.891 1.891 0 0 0-2.582-.697Zm7.164 11.46c-.41-.05-.862.211-1.025.59-.172.4-.49.758-.927 1.008-.438.252-.92.355-1.338.294-.41-.05-.861.21-1.026.59-.172.4-.489.757-.927 1.007-.437.252-.92.356-1.337.294-.41-.05-.863.211-1.026.59a2.157 2.157 0 0 1-.925 1.006l1.091 1.9a1.892 1.892 0 0 0 2.582.698l6.666-3.832a1.89 1.89 0 0 0 .696-2.581l-1.093-1.902-.072.045c-.438.251-.921.354-1.339.293Zm-6.238-6.176a.408.408 0 0 0-.447.36l-.633 5.951a.403.403 0 0 0 .566.413.41.41 0 0 0 .239-.327l.634-5.95a.408.408 0 0 0-.36-.447Zm-1.433 2.566a1.33 1.33 0 1 0-2.431 1.077 1.33 1.33 0 0 0 2.431-1.077Zm-1.692.749a.518.518 0 0 1 .265-.686.518.518 0 0 1 .686.266.517.517 0 0 1-.266.683.517.517 0 0 1-.685-.263Zm4.547-.755a1.332 1.332 0 0 0-.68 1.753 1.334 1.334 0 0 0 1.756.678c.67-.297.973-1.08.68-1.753a1.335 1.335 0 0 0-1.756-.678Zm1.013 1.005a.52.52 0 1 1-.95.421.52.52 0 0 1 .95-.421Zm4.896-1.027c.014-.014.028-.02.04-.02.02 0 .035.018.035.04a.063.063 0 0 1-.02.042c-.525.639-.907 1.385-.907 2.42s.382 1.767.907 2.406c.013.012.02.027.02.04 0 .023-.014.042-.035.042-.012 0-.026-.006-.04-.02l-2.237-2.117c-.112-.094-.183-.202-.183-.358 0-.156.071-.265.183-.358l2.237-2.117Zm1.728-.02c-.83 0-1.154 1.142-1.154 2.502 0 1.361.324 2.488 1.154 2.488.498 0 .924-.283.925-.516 0-.05-.02-.1-.064-.142-.236-.222-.328-.443-.33-.638 0-.372.333-.651.64-.651.422 0 .672.323.672.74 0 .395-.175.724-.363.988a.063.063 0 0 0-.01.033c0 .02.012.038.03.038.012 0 .026-.006.04-.02l2.121-1.99c.107-.088.174-.19.174-.337a.414.414 0 0 0-.174-.336l-2.12-1.99c-.015-.014-.029-.02-.04-.02-.02 0-.032.017-.032.037 0 .01.004.023.011.034.188.263.363.592.363.987 0 .418-.25.74-.673.74a.666.666 0 0 1-.639-.65c.002-.196.094-.417.33-.638a.196.196 0 0 0 .064-.142c-.001-.233-.427-.517-.925-.517Z" stroke="#F2F2F2" stroke-linejoin="round" stroke-width="2">
          </path>
          <g fill="#000" opacity="0.1">
           <path d="m28.676 19.138.059-.009-.434-2.46c-.172-.976-1.095-1.637-2.05-1.469l-9.967 1.758.017.096a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.03.178a.131.131 0 0 1 .152.108l.038.22a.131.131 0 0 1-.104.153l.031.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.152l.032.179a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.152l.032.179a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.152l.031.178a.131.131 0 0 1 .15.109l.04.22a.131.131 0 0 1-.105.152l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.03.178a.131.131 0 0 1 .152.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.132.132 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.017.096 9.967-1.757c.956-.168 1.597-1.105 1.425-2.082l-.434-2.46-.058.012c-.91.16-1.779-.463-1.942-1.392-.164-.929.44-1.814 1.348-1.974Z">
           </path>
           <path d="M18.17 28.407a.131.131 0 0 1-.15-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.152l-.032-.179a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.15-.109l-.04-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.218a.131.131 0 0 1 .106-.153l-.032-.178a.132.132 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.03-.178a.132.132 0 0 1-.152-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.017-.096-9.967 1.757c-.955.168-1.596 1.105-1.424 2.082l.434 2.46a.567.567 0 0 1 .062-.012c.908-.16 1.778.462 1.942 1.391.164.93-.44 1.812-1.35 1.972l-.062.01.434 2.46c.172.976 1.095 1.638 2.05 1.47l9.967-1.758-.017-.097a.131.131 0 0 1 .105-.153l-.031-.178Zm5.367-4.385.104.585-.699.123-.103-.585c-.678.053-1.205-.105-1.626-.396l.426-.93c.363.254.873.43 1.446.329.365-.065.569-.267.533-.472-.043-.244-.337-.292-.8-.31-.711-.02-1.712-.03-1.89-1.045-.115-.65.274-1.308 1.137-1.566l-.107-.604.699-.124.107.611c.515-.024.997.096 1.403.342l-.452.895a1.94 1.94 0 0 0-1.26-.235c-.359.063-.471.236-.438.422.04.225.31.257.792.265.718.026 1.71.063 1.881 1.033.137.772-.26 1.392-1.153 1.662Zm3.553 1.095c.003-.003.006-.005.008-.005.004-.001.008.002.009.007 0 .003 0 .006-.003.01a.813.813 0 0 0-.094.551.803.803 0 0 0 .277.483.014.014 0 0 1 .005.008c.001.004-.001.009-.006.01-.002 0-.005 0-.008-.003l-.54-.373a.098.098 0 0 1-.027-.153l.38-.535Zm.347-.1c-.18.031-.204.304-.15.614.055.31.17.555.35.523.108-.019.189-.1.18-.153a.046.046 0 0 0-.02-.03c-.06-.041-.089-.088-.097-.133-.015-.084.046-.16.112-.172.091-.016.158.047.175.143a.405.405 0 0 1-.039.239.013.013 0 0 0 0 .008c0 .004.003.008.008.007.002 0 .005-.002.007-.006l.38-.534a.099.099 0 0 0-.028-.154l-.539-.372c-.003-.003-.006-.004-.009-.003-.004 0-.006.005-.005.01a.01.01 0 0 0 .003.007.407.407 0 0 1 .119.211c.016.095-.025.178-.116.194-.067.012-.15-.039-.164-.123-.008-.045.003-.099.045-.159a.046.046 0 0 0 .008-.034c-.01-.054-.113-.102-.22-.083Zm-1.271-.264c.002-.057.006-.168.005-.23a.27.27 0 0 0-.029-.111c-.008-.017.006-.03.018-.039a.131.131 0 0 1 .046-.025c.054-.016.085.02.099.092 0 .006.005.008.007.002a.845.845 0 0 1 .02-.04.17.17 0 0 1 .114-.091c.02-.005.037 0 .052.01.037.027.054.085.06.109.004.013.019.072.03.123.01.039.027.037.035.01a4.47 4.47 0 0 1 .093-.232.51.51 0 0 1 .052-.08.1.1 0 0 1 .053-.033.09.09 0 0 1 .057.007c.014.007.04.026.067.103.026.075.072.182.09.209.017.026.04.038.055.036.07-.006.135-.073.172-.105.001-.001.012 0 .016-.002a.14.14 0 0 1 .013-.01l.013-.007a.024.024 0 0 1 .02-.004.043.043 0 0 1 .021.015.026.026 0 0 1 .007.012c0 .007 0 .015-.004.024a.264.264 0 0 1-.03.056c-.008.009-.008.003-.014.01a.563.563 0 0 1-.198.133c-.056.019-.12.018-.16-.036-.045-.062-.086-.174-.115-.24-.005-.009-.022.02-.036.056-.014.035-.1.238-.123.281a.19.19 0 0 1-.032.046.066.066 0 0 1-.035.021.095.095 0 0 1-.048-.001.067.067 0 0 1-.033-.028 1.074 1.074 0 0 1-.044-.156.832.832 0 0 0-.025-.104c-.007-.024-.017-.033-.024-.033-.007-.001-.023.026-.035.053-.007.016-.104.364-.106.375-.005.02-.017.046-.05.047a.37.37 0 0 1-.055-.005c-.043-.006-.018-.198-.019-.218Z">
           </path>
           <path d="M27.458 24.11c-.016-.007-.038.01-.044.02a.566.566 0 0 0-.07.268.804.804 0 0 0 .12-.198c.018-.044.01-.083-.006-.09Zm.5.025c0 .004 0 .01-.002.017a1.03 1.03 0 0 1-.122.234 1.388 1.388 0 0 1-.17.203.646.646 0 0 1-.094.073.282.282 0 0 1-.197.042.176.176 0 0 1-.132-.104.348.348 0 0 1-.03-.1.709.709 0 0 1 .04-.306c.052-.167.15-.21.197-.222.031-.008.087.006.117.067a.215.215 0 0 1 .017.136.66.66 0 0 1-.075.16c-.03.049-.08.1-.144.178.005.012.038.071.097.072.095.001.227-.137.325-.292.12-.191.1-.24.1-.24.021-.024.04-.038.054-.04.008-.002.01.106.013.11a.03.03 0 0 1 .005.012Z">
           </path>
           <path d="M28.659 24.223a.11.11 0 0 1-.005.05.222.222 0 0 1-.03.06.252.252 0 0 1-.055.058.213.213 0 0 1-.08.038.14.14 0 0 1-.071-.002.2.2 0 0 1-.066-.032.238.238 0 0 1-.053-.055.181.181 0 0 1-.03-.067c-.006.021-.096.295-.248.32-.083.015-.134-.028-.155-.093a.446.446 0 0 1-.018-.113 1.99 1.99 0 0 1 .015-.187l.012-.084a.293.293 0 0 0 .002-.07.062.062 0 0 1 .01-.018.194.194 0 0 1 .038-.038.051.051 0 0 1 .016-.01.043.043 0 0 1 .024.002.09.09 0 0 1 .043.03.046.046 0 0 1 .01.018.115.115 0 0 1 0 .033 12.38 12.38 0 0 0-.046.288c-.005.06.007.122.04.119.06-.008.097-.037.196-.298a.32.32 0 0 0 .012-.047 1.71 1.71 0 0 0 .015-.098.204.204 0 0 1 .012-.043.108.108 0 0 1 .02-.033.068.068 0 0 1 .035-.02.068.068 0 0 1 .034 0 .042.042 0 0 1 .02.012.054.054 0 0 1 .011.02.206.206 0 0 1 .005.02V24l-.004.024a.504.504 0 0 0-.011.101.15.15 0 0 0 .004.037c.004.024.03.159.097.173a.098.098 0 0 0 .088-.03c.013-.012.029-.034.043-.053l.008-.012a.133.133 0 0 1 .022-.024.032.032 0 0 1 .013-.007c.005-.001.01 0 .017.003.006.004.01.007.01.012ZM10.55 26.756l.12.687-.82.145-.12-.687c-.798.062-1.417-.124-1.912-.466l.5-1.092a2.27 2.27 0 0 0 1.7.385c.428-.075.668-.312.626-.554-.05-.287-.396-.343-.94-.364-.836-.024-2.01-.035-2.221-1.228-.135-.763.323-1.537 1.336-1.84l-.125-.71.82-.145.127.718a2.89 2.89 0 0 1 1.648.402l-.53 1.052a2.28 2.28 0 0 0-1.482-.276c-.421.074-.553.276-.514.495.046.265.365.302.93.311.845.03 2.01.074 2.211 1.215.16.906-.306 1.635-1.355 1.952Zm4.507-.795.121.687-.82.145-.121-.687c-.797.062-1.417-.124-1.911-.466l.5-1.092a2.27 2.27 0 0 0 1.7.386c.428-.076.668-.313.625-.555-.05-.287-.395-.343-.94-.364-.835-.024-2.01-.035-2.22-1.228-.135-.763.323-1.537 1.336-1.84l-.125-.71.82-.144.127.717a2.89 2.89 0 0 1 1.648.402l-.53 1.052a2.28 2.28 0 0 0-1.482-.276c-.421.074-.553.277-.515.495.047.265.366.302.931.311.844.03 2.01.075 2.211 1.215.16.906-.306 1.635-1.355 1.952Z">
           </path>
          </g>
          <g clip-path="url(#b)">
           <path d="m29.152 18.48.059-.01-.434-2.46c-.172-.976-1.095-1.637-2.05-1.469L16.758 16.3l.017.096a.131.131 0 0 1-.104.153l.031.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.03.178a.131.131 0 0 1 .152.108l.038.22a.131.131 0 0 1-.104.153l.031.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.106.153l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.152l.031.179a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.152l.032.178a.131.131 0 0 1 .15.109l.04.22a.131.131 0 0 1-.106.152l.032.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .15.108l.04.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.039.22a.131.131 0 0 1-.105.153l.031.178a.131.131 0 0 1 .151.108l.017.097 9.967-1.758c.956-.168 1.597-1.105 1.424-2.082l-.433-2.46-.058.012c-.91.16-1.779-.463-1.943-1.392-.163-.929.44-1.813 1.349-1.974Z" fill="#7D1DD0">
           </path>
           <path d="M18.647 27.748a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.03-.178a.131.131 0 0 1-.152-.108l-.038-.22a.131.131 0 0 1 .104-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.152l-.031-.179a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.151-.109l-.04-.22a.131.131 0 0 1 .106-.152l-.032-.178a.131.131 0 0 1-.15-.109l-.04-.22a.131.131 0 0 1 .105-.152l-.03-.178a.131.131 0 0 1-.152-.109l-.038-.22a.131.131 0 0 1 .104-.152l-.031-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.031-.178a.131.131 0 0 1-.151-.108l-.039-.22a.131.131 0 0 1 .105-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .106-.153l-.032-.178a.131.131 0 0 1-.15-.108l-.04-.218a.131.131 0 0 1 .106-.153l-.032-.179a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.152l-.031-.179a.131.131 0 0 1-.15-.108l-.04-.22a.131.131 0 0 1 .105-.152l-.031-.178a.131.131 0 0 1-.151-.109l-.017-.096-9.967 1.758c-.955.168-1.596 1.105-1.424 2.082l.434 2.46.062-.013c.908-.16 1.778.463 1.942 1.392.164.929-.44 1.812-1.35 1.972l-.062.01.434 2.46c.172.976 1.095 1.637 2.05 1.469l9.967-1.758-.017-.096a.131.131 0 0 1 .105-.153l-.031-.178Z" fill="#fff">
           </path>
           <path d="m24.013 23.363.103.585-.698.123-.103-.585c-.678.054-1.205-.105-1.626-.396l.426-.93c.363.255.873.43 1.446.329.365-.065.569-.266.533-.472-.043-.244-.337-.292-.8-.31-.711-.02-1.712-.03-1.89-1.045-.115-.65.274-1.308 1.137-1.566l-.107-.604.699-.123.107.61c.515-.024.997.096 1.403.343l-.452.895a1.94 1.94 0 0 0-1.26-.236c-.359.064-.471.236-.438.422.04.226.31.257.792.265.718.026 1.71.063 1.882 1.034.136.771-.26 1.391-1.154 1.661Z" fill="#FFC209">
           </path>
           <path d="M27.567 24.458c.002-.004.005-.005.007-.006a.01.01 0 0 1 .009.007c0 .003 0 .007-.003.01a.813.813 0 0 0-.094.551.803.803 0 0 0 .277.483.014.014 0 0 1 .005.008c.001.005-.001.01-.006.01-.002 0-.005 0-.008-.003l-.54-.372a.098.098 0 0 1-.05-.07.098.098 0 0 1 .024-.084l.379-.534Zm.346-.101c-.18.032-.204.305-.15.615.055.31.17.554.35.523.108-.02.189-.1.18-.153a.046.046 0 0 0-.02-.03c-.06-.042-.089-.088-.097-.133-.015-.085.045-.16.112-.172.091-.017.158.047.175.142a.406.406 0 0 1-.039.24.013.013 0 0 0 0 .008c0 .004.003.008.008.007.002 0 .005-.002.007-.006l.38-.535c.018-.024.03-.05.023-.083a.098.098 0 0 0-.05-.07l-.54-.373a.017.017 0 0 0-.01-.003c-.003.001-.005.005-.004.01a.01.01 0 0 0 .003.007.407.407 0 0 1 .118.212c.017.095-.024.178-.115.194-.067.012-.15-.039-.165-.124-.007-.044.004-.098.046-.158a.046.046 0 0 0 .008-.035c-.01-.053-.113-.102-.22-.083Zm-1.271-.264c.001-.057.006-.168.005-.23a.27.27 0 0 0-.029-.111c-.008-.017.006-.03.018-.039a.131.131 0 0 1 .046-.025c.054-.016.085.02.099.092 0 .006.005.008.007.002a.848.848 0 0 1 .02-.04.17.17 0 0 1 .114-.091c.02-.005.037 0 .052.01.036.027.054.085.06.109.004.013.019.072.03.123.01.039.027.037.035.01.007-.023.082-.21.093-.232a.502.502 0 0 1 .052-.08.1.1 0 0 1 .053-.033.089.089 0 0 1 .057.007c.014.007.04.026.066.103.027.075.073.182.09.209.018.026.04.038.056.036.07-.006.135-.073.172-.105.001-.001.012 0 .016-.002a.148.148 0 0 1 .013-.01l.013-.007a.033.033 0 0 1 .01-.005l.01.001a.041.041 0 0 1 .022.015.026.026 0 0 1 .006.012c0 .007 0 .015-.004.024a.263.263 0 0 1-.031.056c-.007.009-.007.003-.013.01a.566.566 0 0 1-.198.133c-.056.019-.12.018-.16-.036-.045-.062-.086-.173-.116-.24-.004-.009-.02.02-.035.056a6.76 6.76 0 0 1-.123.281.192.192 0 0 1-.033.046.065.065 0 0 1-.034.02.094.094 0 0 1-.048 0 .066.066 0 0 1-.033-.028 1.06 1.06 0 0 1-.044-.156.814.814 0 0 0-.025-.104c-.008-.024-.017-.033-.024-.033-.007-.001-.023.026-.035.053a16.57 16.57 0 0 0-.107.375c-.004.02-.017.046-.049.047a.367.367 0 0 1-.055-.005c-.044-.006-.018-.198-.02-.218Z" fill="#fff">
           </path>
           <path d="M27.934 23.45c-.016-.007-.038.01-.044.02a.566.566 0 0 0-.071.268.806.806 0 0 0 .12-.197c.019-.045.011-.083-.005-.09Zm.499.026-.001.016a1.057 1.057 0 0 1-.122.234 1.39 1.39 0 0 1-.17.203.646.646 0 0 1-.094.073.274.274 0 0 1-.197.042.176.176 0 0 1-.133-.104.35.35 0 0 1-.029-.1.709.709 0 0 1 .04-.306c.052-.167.15-.21.197-.222.031-.008.086.006.117.067a.215.215 0 0 1 .017.136.658.658 0 0 1-.075.16c-.03.05-.08.1-.144.178.005.012.037.071.097.072.095.002.227-.137.324-.292.12-.191.101-.24.101-.24.021-.024.04-.037.054-.04.008-.002.01.106.013.11a.03.03 0 0 1 .005.013Z" fill="#fff">
           </path>
           <path d="M29.135 23.563a.11.11 0 0 1-.005.05.225.225 0 0 1-.03.06.256.256 0 0 1-.055.058.217.217 0 0 1-.08.038.14.14 0 0 1-.072-.001.195.195 0 0 1-.066-.033.236.236 0 0 1-.053-.054.183.183 0 0 1-.03-.067c-.006.02-.096.294-.247.32-.083.014-.135-.03-.156-.094a.445.445 0 0 1-.018-.113c0-.029.011-.155.015-.186l.012-.085a.298.298 0 0 0 .003-.07.064.064 0 0 1 .01-.018.234.234 0 0 1 .038-.038.047.047 0 0 1 .016-.01.043.043 0 0 1 .024.002.094.094 0 0 1 .043.03.046.046 0 0 1 .01.018.113.113 0 0 1-.001.033l-.046.288c-.004.06.008.123.04.119.06-.008.098-.037.197-.298a.307.307 0 0 0 .011-.047l.008-.05.007-.048a.206.206 0 0 1 .012-.043.108.108 0 0 1 .02-.033.068.068 0 0 1 .035-.02.067.067 0 0 1 .035 0 .042.042 0 0 1 .02.012.055.055 0 0 1 .011.02.206.206 0 0 1 .005.02v.016a.712.712 0 0 1-.01.053.54.54 0 0 0-.006.072.19.19 0 0 0 .004.037c.005.024.03.159.098.173a.098.098 0 0 0 .087-.029.352.352 0 0 0 .043-.054.462.462 0 0 1 .03-.036.035.035 0 0 1 .014-.007c.005 0 .01 0 .017.003.005.004.009.008.01.012Z" fill="#fff">
           </path>
           <path d="m11.025 26.097.122.687-.82.145-.122-.688c-.797.063-1.416-.123-1.91-.465l.5-1.093a2.27 2.27 0 0 0 1.699.386c.428-.075.668-.312.626-.554-.05-.287-.396-.343-.94-.364-.835-.024-2.01-.035-2.221-1.228-.135-.763.323-1.537 1.337-1.84l-.126-.71.82-.145.127.718a2.89 2.89 0 0 1 1.648.402l-.53 1.052a2.28 2.28 0 0 0-1.482-.276c-.42.074-.553.276-.514.495.046.265.366.302.93.311.845.03 2.01.074 2.211 1.215.16.906-.306 1.634-1.355 1.952Zm4.508-.795.121.687-.82.145-.121-.687c-.797.062-1.416-.124-1.911-.466l.5-1.092a2.27 2.27 0 0 0 1.7.385c.428-.075.668-.312.625-.554-.05-.287-.395-.343-.94-.364-.835-.024-2.01-.035-2.22-1.228-.135-.763.323-1.537 1.336-1.84l-.125-.71.82-.145.127.718a2.89 2.89 0 0 1 1.648.402l-.53 1.052a2.28 2.28 0 0 0-1.482-.276c-.421.074-.553.276-.514.495.046.265.365.302.93.311.844.03 2.01.074 2.211 1.215.16.906-.306 1.635-1.355 1.952Z" fill="#7D1DD0">
           </path>
          </g>
          <path d="M15.714 12.967 9.048 16.8c-.905.52-1.589 1.029-1.528 1.137l.21.365.472.819c.437-.252.82-.493 1.105-.692.272-.19.725-.452 1.026-.59.303-.138.72-.358 1.157-.608.438-.253.82-.494 1.108-.694.272-.19.725-.451 1.025-.59.303-.137.72-.357 1.157-.608.439-.252.821-.494 1.108-.694a8.16 8.16 0 0 1 1.026-.59c.303-.138.72-.357 1.157-.608l.073-.043-.21-.364-.26-.454-.21-.364c-.061-.109-.845.226-1.75.746Z" fill="#FFC209">
          </path>
          <path d="M9.541 2.231 2.875 6.063a1.89 1.89 0 0 0-.695 2.58l5.732 9.972a2.16 2.16 0 0 0 .924-1.008 1.04 1.04 0 0 1 1.026-.59c.417.062.9-.04 1.338-.292.438-.252.755-.609.927-1.009a1.04 1.04 0 0 1 1.026-.59c.416.062.9-.042 1.337-.293.438-.252.755-.608.927-1.008.163-.38.617-.64 1.027-.59.417.061.9-.042 1.336-.294.025-.014.049-.03.073-.045l-5.73-9.968a1.891 1.891 0 0 0-2.582-.697Z" fill="#7D1DD0">
          </path>
          <path d="M16.705 13.691c-.41-.05-.862.211-1.025.59-.172.4-.49.758-.927 1.008-.438.252-.92.355-1.338.294-.41-.05-.861.21-1.026.59-.172.4-.489.757-.927 1.007-.437.252-.92.356-1.337.294-.41-.05-.863.211-1.026.59a2.157 2.157 0 0 1-.925 1.006l1.091 1.9a1.892 1.892 0 0 0 2.582.698l6.666-3.832a1.89 1.89 0 0 0 .696-2.581l-1.093-1.902-.072.045c-.438.251-.921.354-1.339.293Z" fill="#A56CDF">
          </path>
          <path d="M10.467 7.515a.408.408 0 0 0-.447.36l-.633 5.951a.403.403 0 0 0 .566.413.41.41 0 0 0 .239-.327l.634-5.95a.408.408 0 0 0-.36-.447ZM9.034 10.08a1.33 1.33 0 1 0-2.431 1.077 1.33 1.33 0 0 0 2.431-1.076Zm-1.692.75a.518.518 0 0 1 .265-.686.518.518 0 0 1 .686.266.517.517 0 0 1-.266.683.516.516 0 0 1-.685-.263Zm4.548-.755a1.332 1.332 0 0 0-.681 1.753 1.334 1.334 0 0 0 1.756.678c.67-.297.973-1.08.68-1.753a1.335 1.335 0 0 0-1.756-.678Zm1.012 1.005a.52.52 0 1 1-.95.421.52.52 0 0 1 .95-.421Z" fill="#FFC209">
          </path>
          <g filter="url(#c)">
           <path d="M19.37 20.013a7.484 7.484 0 1 0 0-14.969 7.484 7.484 0 0 0 0 14.969Z" fill="#FFE14D">
           </path>
           <path d="M26.854 12.527c0-4.127-3.357-7.484-7.484-7.484v14.969c4.127 0 7.484-3.358 7.484-7.485Z" fill="#FB3">
           </path>
           <path d="M19.37 18.228a5.708 5.708 0 0 1-5.7-5.7 5.708 5.708 0 0 1 5.7-5.702 5.708 5.708 0 0 1 5.701 5.701 5.708 5.708 0 0 1-5.7 5.701Z" fill="#FB3">
           </path>
           <path d="M25.071 12.527c0-3.143-2.557-5.7-5.7-5.7v11.401c3.143 0 5.7-2.558 5.7-5.7Z" fill="#E68A2E">
           </path>
           <path clip-rule="evenodd" d="M17.798 10.052c.014-.014.028-.02.04-.02.02 0 .035.018.035.04a.063.063 0 0 1-.02.042c-.524.639-.906 1.385-.906 2.421 0 1.034.382 1.766.906 2.405.013.013.02.028.02.041 0 .023-.014.04-.035.04-.012 0-.026-.005-.04-.02l-2.237-2.115c-.111-.095-.183-.203-.183-.359 0-.155.072-.265.183-.358l2.237-2.117Zm1.728-.02c-.83 0-1.154 1.142-1.154 2.503 0 1.36.324 2.487 1.154 2.487.498 0 .924-.283.925-.516 0-.05-.02-.1-.063-.141-.237-.223-.329-.444-.33-.638a.667.667 0 0 1 .639-.652c.423 0 .672.323.672.74 0 .395-.175.725-.363.988a.063.063 0 0 0-.01.033c0 .02.013.038.03.038.012 0 .026-.006.04-.02l2.122-1.99c.106-.088.174-.19.174-.337 0-.146-.068-.248-.174-.336l-2.122-1.99c-.014-.014-.027-.02-.04-.02-.018 0-.03.017-.03.038 0 .01.003.022.01.033.188.263.363.593.363.987 0 .418-.25.74-.672.74a.666.666 0 0 1-.64-.65c.002-.195.094-.417.33-.638a.196.196 0 0 0 .064-.142c0-.233-.427-.517-.925-.517Z" fill="#FFE14D" fill-rule="evenodd">
           </path>
          </g>
         </g>
         <defs>
          <clippath id="a">
           <path d="M.5.5h32v32H.5z" fill="#fff">
           </path>
          </clippath>
          <clippath id="b">
           <path d="m4.8 18.407 23.664-4.172 2.086 11.832L6.886 30.24z" fill="#fff">
           </path>
          </clippath>
          <filter color-interpolation-filters="sRGB" filterunits="userSpaceOnUse" height="34.97" id="c" width="34.969" x="1.885" y="-1.957">
           <feflood flood-opacity="0" result="BackgroundImageFix">
           </feflood>
           <fecolormatrix in="SourceAlpha" result="hardAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0">
           </fecolormatrix>
           <feoffset dy="3">
           </feoffset>
           <fegaussianblur stddeviation="5">
           </fegaussianblur>
           <fecolormatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.15 0">
           </fecolormatrix>
           <feblend in2="BackgroundImageFix" result="effect1_dropShadow_612_164067">
           </feblend>
           <feblend in="SourceGraphic" in2="effect1_dropShadow_612_164067" result="shape">
           </feblend>
          </filter>
         </defs>
        </svg>
        <div class="hidden xl:flex flex-col ml-2 text-xs">
         <span class="leading-tight">
          Benefícios Meu
         </span>
         <span class="leading-none">
          Carrefour
         </span>
        </div>
       </a>
       <a aria-label="Meus pedidos" class="hidden md:flex items-center hover:text-default" href="https://www.carrefour.com.br/account#/orders">
        <svg fill="none" height="28" viewbox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
         <path d="M1.25 4.09h12.5M13.75 4.09l-3.41-2.84H4.66L1.25 4.09v9.66h12.5z" stroke="#205BC6">
         </path>
         <path d="M9.205 8.068h-3.41V4.091L6.933 1.25H8.07l1.136 2.84z" stroke="#205BC6">
         </path>
        </svg>
        <div class="hidden xl:flex flex-col ml-2 text-xs">
         <span class="leading-tight">
          Meus
         </span>
         <span class="leading-none">
          Pedidos
         </span>
        </div>
       </a>
       <a aria-label="Meus favoritos" class="hidden md:flex items-center hover:text-default" href="https://www.carrefour.com.br/account#/lists">
        <svg fill="#205BC6" height="28" viewbox="0 0 64 64" xml:space="preserve" xmlns="http://www.w3.org/2000/svg">
         <path d="M1 21c0 20 31 38 31 38s31-18 31-38c0-8.285-6-16-15-16-8.285 0-16 5.715-16 14 0-8.285-7.715-14-16-14C7 5 1 12.715 1 21z" fill="none" stroke="#1E5BC6" stroke-miterlimit="10" stroke-width="4">
         </path>
        </svg>
        <div class="hidden xl:flex flex-col ml-2 text-xs">
         <span class="leading-tight">
          Meus
         </span>
         <span class="leading-none">
          Favoritos
         </span>
        </div>
       </a>
       <a aria-label="Carrinho" class="px-1 py-2 hover:bg-blue-200 rounded-md relative" href="https://www.carrefour.com.br/checkout">
        <svg fill="#FFFFFF" height="28" viewbox="0 0 25 26" xmlns="http://www.w3.org/2000/svg">
         <path d="M7.583 24.917a2.167 2.167 0 1 0 0-4.334 2.167 2.167 0 0 0 0 4.334Zm13 0a2.167 2.167 0 1 0 0-4.334 2.167 2.167 0 0 0 0 4.334ZM5.056 6.5h18.777l-2.166 10.833H6.5L4.333 1.083h-3.25" stroke="#1E5BC6" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.5">
         </path>
        </svg>
        <span class="absolute text-xs text-center text-white rounded-full bg-green-600 right-[-5px] top-[3px] w-[18px] h-[18px]">
         0
        </span>
       </a>
      </div>
     </div>
     <form action="/busca" autocomplete="off" class="relative md:z-auto items-center w-full flex md:hidden" data-discover="true" method="get">
      <input class="flex h-9 w-full px-2 py-2 border rounded-l-md text-sm border-default focus-visible:outline-none" data-testid="search-bar" name="term" placeholder="Pesquise por produtos ou marcas" required="" type="text" value=""/>
      <button aria-label="Buscar produtos" class="inline-flex items-center justify-center text-white rounded-r-md bg-default h-9 px-3 py-2 w-12" data-testid="search-button" type="submit">
       <svg fill="none" height="20" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M10 4a6 6 0 1 0 0 12 6 6 0 0 0 0-12m-8 6a8 8 0 1 1 14.32 4.906l5.387 5.387a1 1 0 0 1-1.414 1.414l-5.387-5.387A8 8 0 0 1 2 10" fill="currentColor">
        </path>
       </svg>
      </button>
     </form>
    </div>
   </div>
   <nav aria-label="Navegação de departamentos" class="hidden md:flex w-full bg-background-alt h-10 px-2 items-center" data-testid="departments">
    <div class="container-default justify-between h-full">
     <div class="relative group flex h-full items-center">
      <button class="flex text-primary font-bold items-center pl-3 pr-2 py-1 rounded-t-lg hover:bg-white hover:shadow-lg group-hover:bg-white group-hover:shadow-lg" type="button">
       Departamentos
       <!-- -->
       <svg class="fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
        </path>
       </svg>
      </button>
      <div class="hidden group-hover:flex absolute max-w-default z-dropdown top-9" data-testid="dropdown-department">
       <ul class="h-max bg-background shadow-lg text-sm flex-none w-60">
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/celulares-smartphones-e-smartwatches#crfint=hm|header-menu-departamentos|Celulares-Smartphones-e-Smartwatches|1">
          Celulares &amp; Smartphones
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/eletrodomesticos?order=OrderByTopSaleDESC#crfint=hm|header-menu-departamentos|eletrodomesticos|2">
          Eletrodomésticos
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/tvs-e-video#crfint=hm|header-menu-departamentos|tv-e-audio|3">
          Tvs e Vídeo
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/informatica?order=OrderByTopSaleDESC#crfint=hm|header-menu-departamentos|informatica|4">
          Informática
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/automotivo?order=OrderByTopSaleDESC#crfint=hm|header-menu-departamentos|automotivo|5">
          Automotivo
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/eletroportateis#crfint=hm|header-menu-departamentos|eletroportateis|6">
          Eletroportáteis
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/pet-care#crfint=hm-tlink|todos-departamentos|1|pet-shop|11">
          Mundo Pet
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/cama-mesa-e-banho#crfint=hm|header-menu-departamentos|mundo-casa|1">
          Mundo Casa
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/audio#crfint=hm|header-menu-departamentos|audio|9">
          Áudio
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/mundo-gamer#crfint=hm-tlink%7Cinformatica%7Cmundo-informatica_mundo-gamer%7C2">
          Mundo Gamer
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/mundo-bebe#crfimt=home|shop|botton|mundo-bebe|4|092023">
          Mundo Bebê
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
        <li class="border-b">
         <span class="flex justify-between p-2 hover:bg-gray-100 cursor-pointer">
          Mercearia
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </span>
        </li>
        <li class="border-b">
         <a class="flex justify-between p-2 hover:bg-gray-100" href="https://www.carrefour.com.br/">
          Todos os Departamentos
          <svg class="-rotate-90 fill-primary" fill="#1E5BC6" height="24" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
           <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
           </path>
          </svg>
         </a>
        </li>
       </ul>
      </div>
     </div>
     <ul class="flex flex-1 items-center justify-between mx-6 whitespace-nowrap scroll-container overflow-x-auto overflow-y-hidden">
      <li class="inline-block">
       <a class="text-sm px-2 py-2 rounded-lg hover:bg-white hover:shadow-lg" href="https://www.carrefour.com.br/colecao/15129?map=productClusterIds&amp;order=OrderByTopSaleDESC#crfimt=hm-tlink|carrefour|menu|campanha|ofertas-da-semana|1|130123">
        Ofertas da Semana
       </a>
      </li>
      <li class="inline-block">
       <a class="text-sm px-2 py-2 rounded-lg hover:bg-white hover:shadow-lg" href="/cupons#crfimt=hm-tlink|carrefour|menu|campanha|cupons_08082025">
        Cupons
       </a>
      </li>
      <li class="inline-block">
       <a class="text-sm px-2 py-2 rounded-lg hover:bg-white hover:shadow-lg" href="/wl/mundo-criancas#crfimt=hm-tlink|carrefour|menu|campanha|mundo-crianca|3|220825">
        Brinquedos
       </a>
      </li>
      <li class="inline-block">
       <a class="text-sm px-2 py-2 rounded-lg hover:bg-white hover:shadow-lg" href="https://www.carrefour.com.br/retire-na-loja#crfimt=hm-tlink|carrefour|menu|campanha|retire-na-loja|4|31072024">
        Retire na Loja
       </a>
      </li>
      <li class="inline-block">
       <a class="text-sm px-2 py-2 rounded-lg hover:bg-white hover:shadow-lg" href="https://www.carrefour.com.br/tvs-e-video#crfimt=hm-tlink|carrefour|menu|campanha|tvs-e-video|6|31072024">
        Tv &amp; Vídeo
       </a>
      </li>
      <li class="inline-block">
       <a class="text-sm px-2 py-2 rounded-lg hover:bg-white hover:shadow-lg" href="https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartphones/#crfimt=hm-tlink|carrefour|menu|campanha|smartphone|6|31072024">
        Celulares
       </a>
      </li>
      <li class="inline-block">
       <a class="text-sm px-2 py-2 rounded-lg hover:bg-white hover:shadow-lg" href="https://www.carrefour.com.br/informatica/notebook?order=OrderByTopSaleDESC#crfimt=hm-tlink|carrefour|menu|campanha|informatica|7|3172024">
        Informática
       </a>
      </li>
      <li class="inline-block">
       <a class="text-sm px-2 py-2 rounded-lg hover:bg-white hover:shadow-lg" href="/wl/pneus-e-auto#crfimt=hm-tlink|carrefour|menu|campanha|pneus|8|190825">
        Pneus
       </a>
      </li>
      <li class="inline-block">
       <a class="text-sm px-2 py-2 rounded-lg hover:bg-white hover:shadow-lg" href="https://www.carrefour.com.br/eletrodomesticos#crfimt=hm-tlink|carrefour|menu|campanha|midea|9|16082024">
        Eletrodomésticos
       </a>
      </li>
     </ul>
     <div class="flex items-center h-full">
      <a class="flex items-center text-primary font-bold text-sm px-2 py-1 rounded-lg hover:bg-white hover:shadow-lg" href="https://aquisicao.carrefoursolucoes.com.br/?utm_source=ecom&amp;utm_medium=home-shopping&amp;utm_campaign=fluxo_aquis_banco">
       <svg class="mr-1" fill="#1E5BC6" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" d="M3 4.75c-.69 0-1.25.56-1.25 1.25v12c0 .69.56 1.25 1.25 1.25h18c.69 0 1.25-.56 1.25-1.25V6c0-.69-.56-1.25-1.25-1.25zM.25 6A2.75 2.75 0 0 1 3 3.25h18A2.75 2.75 0 0 1 23.75 6v12A2.75 2.75 0 0 1 21 20.75H3A2.75 2.75 0 0 1 .25 18z" fill="#1E5BC6" fill-rule="evenodd">
        </path>
        <path clip-rule="evenodd" d="M9.559 8.28q.03-.031.058-.03c.031 0 .053.028.052.061a.1.1 0 0 1-.03.062c-.77.962-1.332 2.088-1.332 3.648s.561 2.663 1.333 3.625q.029.032.03.062c0 .034-.022.062-.053.062q-.027 0-.058-.03l-3.29-3.19c-.164-.141-.269-.306-.269-.54s.105-.4.269-.54zM12.053 8c-1.288 0-1.79 1.83-1.79 4.012S10.764 16 12.052 16c.773 0 1.432-.454 1.434-.827a.32.32 0 0 0-.1-.228c-.366-.355-.509-.71-.51-1.023-.002-.597.515-1.042.99-1.042.656 0 1.043.516 1.043 1.185 0 .633-.27 1.162-.562 1.584a.1.1 0 0 0-.017.053c0 .033.02.06.049.06q.027.001.06-.031l3.291-3.19c.164-.142.269-.306.269-.54 0-.236-.105-.4-.269-.54l-3.29-3.191q-.034-.032-.061-.032c-.03 0-.049.028-.049.06q0 .027.017.055c.292.422.562.95.562 1.583 0 .668-.387 1.185-1.042 1.185-.476 0-.993-.445-.992-1.043.002-.312.145-.667.511-1.022a.32.32 0 0 0 .1-.228C13.485 8.455 12.826 8 12.053 8" fill="#1E5BC6" fill-rule="evenodd">
        </path>
       </svg>
       Cartão Carrefour
      </a>
     </div>
    </div>
   </nav>
   <div class="bg-background p-2 border-b">
    <div class="container-default">
     <div>
      <div class="flex items-center pt-1">
       <span class="text-sm text-primary flex items-center gap-x-2 cursor-pointer">
        <svg class="fill-primary" viewbox="3.75 2.25 16.5 20.25" width="14" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" fill-rule="evenodd">
         </path>
        </svg>
        <div class="flex gap-x-1">
         <span>
          Ofertas para:
         </span>
         <span class="font-bold" data-testid="region-label">
          São Paulo
         </span>
        </div>
       </span>
       <button class="flex items-center gap-1 ml-2 text-sm text-primary" data-testid="open-modal" type="button">
        <svg class="fill-primary" fill="#1E5BC6" height="28" viewbox="0 0 15 15" width="24" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
         </path>
        </svg>
       </button>
      </div>
     </div>
    </div>
   </div>
  </header>
  <div class="my-4 max-w-default mx-auto">
   <div class="relative container-default flex-col">
    <div>
     <div class="relative flex justify-center items-center flex-col w-full">
      <button aria-label="Item Anterior" class="absolute btn-circle bg-transparent top-1/2 transform -translate-y-1/2 bg-white hover:border-primary hover:shadow-md hover:shadow-primary transition-shadow -left-3" type="button">
       <svg class="rotate-90" fill="#1E5BC6" height="20" viewbox="0 0 15 15" width="20" xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
        </path>
       </svg>
      </button>
      <div class="grid grid-container w-full snap-x snap-mandatory scroll-smooth grid-flow-col" style="--gap: 1rem; --xs-col-size: calc((100% / 1) - (var(--gap, 1rem) * (1 - 1) / 1)); --sm-col-size: calc((100% / 1) - (var(--gap, 1rem) * (1 - 1) / 1)); --md-col-size: calc((100% / 1) - (var(--gap, 1rem) * (1 - 1) / 1)); --lg-col-size: calc((100% / 1) - (var(--gap, 1rem) * (1 - 1) / 1));">
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" data-discover="true" href="/colecao/10671?map=productClusterIds&amp;order=#crfimt=home|shop|rotativo|sinal-verde_Linha branca _4p_05-09-a-07-09|1">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/2bb480e3-d7a2-4b99-9a12-25e957f46aa8___92cb7b6899e4f3beaef14279a1a8603e.png"/>
         <img class="w-full h-auto" fetchpriority="high" loading="eager" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/7936bb32-3ba4-4bdc-87fa-51a5b1ababfc___9e2a4853b4b57041d5bd65d253d2cbe5.png?quality=8"/>
        </picture>
       </a>
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" data-discover="true" href="/colecao/28228?map=productClusterIds&amp;order=OrderByTopSaleDESC#crfimt=home|shop|rotativo|sinal-verde_Informática_4p_05-09-a-07-09|2">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/0c45fddb-f4f7-4e18-98e3-787fd1930e3c___a2de7f83691a40e9ff1aff236dd1e1c2.png"/>
         <img class="w-full h-auto" fetchpriority="low" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/beb272a1-d32c-4d57-91f1-0fde9cb35cbe___0cdef98e58910ef31227ce3baf5cafe3.png?quality=8"/>
        </picture>
       </a>
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" data-discover="true" href="/colecao/26477?map=productClusterIds&amp;order=OrderByTopSaleDESC#crfimt=home|shop|rotativo|sinal-verde_moveis_4p_05-09-a-07-09|3">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/298616e5-0a37-4868-97b0-118e2c1b7e6e___f6efb3a1b7ccf26d64219266fc2fcc5a.png"/>
         <img class="w-full h-auto" fetchpriority="low" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/a834ae2f-6af1-41ec-949d-56795764b0f9___57b6a1c9a6aacd190d76b8e2cb7db065.png?quality=8"/>
        </picture>
       </a>
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" data-discover="true" href="/colecao/28260?map=productClusterIds#crfimt=home|shop|rotativo|esquenta-aniversario_geral_1p_29-08-a-04-09|1">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/dfac710f-2826-40d3-bca4-64d265870fb0___99e4f801baf55aac2f5abb3ebee6f167.png"/>
         <img class="w-full h-auto" fetchpriority="low" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/3de9a77e-e3a0-4090-a093-5795a4cfa9ed___09406f502752569352be48e88f6e4df1.png?quality=8"/>
        </picture>
       </a>
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" data-discover="true" href="/colecao/15161?map=productClusterIds#crfimt=home|shop|rotativo|esquenta-aniversario_PGC_1p_29-08-a-04-09|4">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/1960c1e1-fcf8-4bea-b2ef-798cd9529a4e___df56f11bf6d9ee6690546999f9ffdab3.png"/>
         <img class="w-full h-auto" fetchpriority="low" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/4e0fb360-539e-4008-ad13-9ee8496954b7___49c2c8ff99072a4ec204b3998f1c7998.png?quality=8"/>
        </picture>
       </a>
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" data-discover="true" href="/colecao/27953?map=productClusterIds#crfimt=home|shop|rotativo|dia-do-gamer_games_1p_29-08-a-31-08|5">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/4ad0747f-1804-4afa-89e7-739cd81365eb___61040cbac845614c239484ddc0e7e408.png"/>
         <img class="w-full h-auto" fetchpriority="low" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/02904f8d-d299-4329-b883-adc289989ceb___e4e2b1850978fc91fee8ff24f71fcf6c.png?quality=8"/>
        </picture>
       </a>
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" data-discover="true" href="/colecao/27039?map=productClusterIds#crfimt=home|shop|rotativo|institucional_Portáteis_1p_22-08-a-10-09|7">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/9f7059d7-4ddc-4b40-a6df-cbe2b951eaa4___95ab1083397b9b4ef6292452c981067b.png"/>
         <img class="w-full h-auto" fetchpriority="low" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/b5e1c313-4c4a-4954-9754-f4e38430d4c3___22c71f793e8f390fb17e33be02f4bba2.png?quality=8"/>
        </picture>
       </a>
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" data-discover="true" href="/colecao/28028/score-desc/0?map=productClusterIds#crfimt=home|shop|rotativo|Volta-as-aulas_bazar+info_1p_21-07-a-31-07|9">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/a016dfc2-21d5-4ee4-81a9-f7d638f19970___3953b48b98cd9ce11f10a500a1b54c06.png"/>
         <img class="w-full h-auto" fetchpriority="low" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/502e04e3-2bd9-4eb8-9b11-aa78741dde8c___c2abd1a309ac306d98fc75760eaf98ea.png?quality=8"/>
        </picture>
       </a>
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" data-discover="true" href="/colecao/21732?map=productClusterIds#crfimt=home|shop|rotativo|institucional_Fitness_1p_22-08-a-10-09|8">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/177bb017-8646-4099-8f8b-91d0e5ac986d___2966d2e525c17aa720d57725c1f7f283.png"/>
         <img class="w-full h-auto" fetchpriority="low" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/38200c98-ecea-4ffb-8b0f-787a31b7730d___89bb48d5d8010f1ef33dd44bce3fd400.png?quality=8"/>
        </picture>
       </a>
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" href="https://www.carrefour.com.br/cupons#crfimt=home|shop|rotativo|banner-pagina-de-cupons_15-08|7">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/40970a73-a9a3-4831-a2ea-48c3a8e0a5f4___a64395aa2d4d78d3029a13383c7b63e6.png"/>
         <img class="w-full h-auto" fetchpriority="low" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/05dc7daf-345c-4c8b-913e-58bd72942b8c___d7e32725246a9739e91c91e551d9ae66.png?quality=8"/>
        </picture>
       </a>
       <a class="flex justify-center items-center w-full snap-center aspect-[4/3] md:aspect-[4/1]" href="https://aquisicao.carrefoursolucoes.com.br/?utm_source=ecommerce&amp;utm_medium=banner&amp;utm_campaign=banner_aquisicao_shop&amp;utm_term=banner_shop&amp;utm_content=cartao_crf#crfimt">
        <picture class="w-full">
         <source media="(min-width: 768px)" srcset="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/9b639b03-6894-46c9-b900-7540152ca507___4ab68ac9a0a620fe048fcb53f3bb1f8c.jpg"/>
         <img alt="Cartão Carrefour" class="w-full h-auto" fetchpriority="low" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/5eecab3e-bbaa-4565-8b50-5ebb586f8814___d4904e8019c744d9623b1dd20143c7f1.jpg?quality=8"/>
        </picture>
       </a>
      </div>
      <button aria-label="Próximo item" class="absolute btn-circle bg-transparent top-1/2 transform -translate-y-1/2 bg-white hover:border-primary hover:shadow-md hover:shadow-primary transition-shadow -right-3" type="button">
       <svg class="-rotate-90" fill="#1E5BC6" height="20" viewbox="0 0 15 15" width="20" xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
        </path>
       </svg>
      </button>
     </div>
    </div>
    <div class="w-full my-4">
     <div>
      <div class="relative flex justify-center items-center flex-col w-full">
       <button aria-label="Item Anterior" class="absolute btn-circle bg-transparent top-1/2 transform -translate-y-1/2 bg-white hover:border-primary hover:shadow-md hover:shadow-primary transition-shadow -left-3" type="button">
        <svg class="rotate-90" fill="#1E5BC6" height="20" viewbox="0 0 15 15" width="20" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
         </path>
        </svg>
       </button>
       <div class="grid grid-container w-full snap-x snap-mandatory scroll-smooth grid-flow-col" style="--gap: 1rem; --xs-col-size: calc((100% / 2) - (var(--gap, 1rem) * (2 - 1) / 2)); --sm-col-size: calc((100% / 2) - (var(--gap, 1rem) * (2 - 1) / 2)); --md-col-size: calc((100% / 3) - (var(--gap, 1rem) * (3 - 1) / 3)); --lg-col-size: calc((100% / 4) - (var(--gap, 1rem) * (4 - 1) / 4));">
        <a class="aspect-square snap-center" data-discover="true" href="/colecao/18341?map=productClusterIds&amp;order=#crfimt=home|shop|thumb|sinal-verde_Pneus_4p_05-09-a-07-09|1">
         <img class="w-full object-cover rounded-[8px]" loading="eager" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/1410cc29-027d-482c-9cb3-6feba5a84379___7e01d429128b74e3acd0c866cdfbc0cf.png?quality=8"/>
        </a>
        <a class="aspect-square snap-center" data-discover="true" href="/colecao/16589?map=productClusterIds&amp;order=OrderByPriceASC#crfimt=home|shop|thumb|sinal-verde_Telefonia_4p_05-09-a-07-09|2">
         <img class="w-full object-cover rounded-[8px]" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/4c95e4ae-afdc-4250-b05f-81d3090d1085___1d01e603c98ef4bfdbb0c5be5a9745e6.png?quality=8"/>
        </a>
        <a class="aspect-square snap-center" data-discover="true" href="/colecao/7335?map=productClusterIds&amp;order=OrderByPriceASC#crfimt=home|shop|thumb|sinal-verde_Tvs_4p_05-09-a-07-09|3">
         <img class="w-full object-cover rounded-[8px]" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/9df324fc-97b1-456e-a258-08e534849163___d599ae324b03ad1a3d0b6ded2fc6d413.png?quality=8"/>
        </a>
        <a class="aspect-square snap-center" data-discover="true" href="/colecao/22497?map=productClusterIds&amp;order=OrderByTopSaleDESC#crfimt=home|shop|thumb|sinal-verde_Climatização_4p_05-09-a-07-09|4">
         <img class="w-full object-cover rounded-[8px]" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/3d258543-96ef-48e3-928c-9bab09fddcb0___c0c58a75fcc9c6703375fef9f9a5f3c5.png?quality=8"/>
        </a>
       </div>
       <button aria-label="Próximo item" class="absolute btn-circle bg-transparent top-1/2 transform -translate-y-1/2 bg-white hover:border-primary hover:shadow-md hover:shadow-primary transition-shadow -right-3" type="button">
        <svg class="-rotate-90" fill="#1E5BC6" height="20" viewbox="0 0 15 15" width="20" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
         </path>
        </svg>
       </button>
      </div>
     </div>
    </div>
    <div class="my-7 w-full">
     <div class="flex items-center justify-between relative py-2 mb-5">
      <div class="flex flex-row items-center">
       <div class="w-1 h-9 rounded-lg bg-default mr-2">
       </div>
       <a href="https://www.carrefour.com.br/colecao/15129?map=productClusterIds#crfimt=home|shop|vitrine-2|ofertas_da_semana_0904|1">
        <h3 class="text-base text-default-dark font-bold flex">
         <span>
          Ofertas da semana
         </span>
         <svg class="fill-default w-6 -rotate-90" fill="#1E5BC6" viewbox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
          <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
          </path>
         </svg>
        </h3>
       </a>
      </div>
     </div>
     <div>
      <div class="relative flex justify-center items-center flex-col w-full">
       <button aria-label="Item Anterior" class="absolute btn-circle bg-transparent top-1/2 transform -translate-y-1/2 bg-white hover:border-primary hover:shadow-md hover:shadow-primary transition-shadow -left-3" type="button">
        <svg class="rotate-90" fill="#1E5BC6" height="20" viewbox="0 0 15 15" width="20" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
         </path>
        </svg>
       </button>
       <div class="grid grid-container w-full snap-x snap-mandatory scroll-smooth grid-flow-col relative" style="--gap: 0.5rem; --xs-col-size: 150px; --sm-col-size: calc((100% / 3) - (var(--gap, 1rem) * (3 - 1) / 3)); --md-col-size: calc((100% / 4) - (var(--gap, 1rem) * (4 - 1) / 4)); --lg-col-size: calc((100% / 6) - (var(--gap, 1rem) * (6 - 1) / 6));">
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/carrefour/pneus.php">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="Kit 4 Pneus Aro 15 185/65R15 Westlake 88H Z108 CR65772" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/141365353/kit-4-pneus-aro-15-185-65r15-westlake-88h-z108-cr65772-1.jpg?v=638485461699500000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/retire_loja.jpg"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           Kit 4 Pneus Aro 15 185/65R15 Westlake 88H Z108 CR65772
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <span class="text-sm text-light text-muted-foreground line-through">
              R$ 1.281,90
             </span>
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -18%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 1.050,86
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 1.164,90
             <br/>
             em até
             <span class="text-primary font-bold">
              20x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 58,24
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/carrefour/impressora.php">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="Impressora Epson EcoTank L1250 Tanque de Tinta Colorida Wi-Fi Bivolt Preta" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/187069378/3602095_1.jpg.jpg?v=638780855069730000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/retire_loja.jpg"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           Impressora Epson EcoTank L1250 Tanque de Tinta Colorida Wi-Fi Bivolt Preta
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <span class="text-sm text-light text-muted-foreground line-through">
              R$ 1.079,00
             </span>
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -26%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 799,00
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 887,78
             <br/>
             em até
             <span class="text-primary font-bold">
              15x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 59,18
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/carrefour/microondas.php">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="Micro-ondas Mesa Panasonic 21L Espelhada Desodorizador Nn-St27lwruk Branco 110V" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/83970717/9279818e1f7f4001ae3944d65fd6c04e.jpg?v=638026003918370000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/ofertas_semana.jpg"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           Micro-ondas Mesa Panasonic 21L Espelhada Desodorizador Nn-St27lwruk Branco 110V
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <span class="text-sm text-light text-muted-foreground line-through">
              R$ 665,56
             </span>
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -25%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 499,90
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 549,34
             <br/>
             em até
             <span class="text-primary font-bold">
              12x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 45,77
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/carrefour/cadeira.php">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="Cadeira de Alimentação Portátil Burigotto Poke Branca Suporta Até 15Kg" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/53298730/cadeira-ref-poke-branco-burigotto-1.jpg?v=637886606811130000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/ofertas_semana.jpg"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           Cadeira de Alimentação Portátil Burigotto Poke Branca Suporta Até 15Kg
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <span class="text-sm text-light text-muted-foreground line-through">
              R$ 282,40
             </span>
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -30%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 199,00
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 234,12
             <br/>
             em até
             <span class="text-primary font-bold">
              15x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 15,60
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/carrefour/pneu.php">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="Pneu Aro 14 Firestone F-600 175/65 R14 82T" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/177830393/9b4f5e956d454ed5bddbfd45de17d363.jpg?v=638663463910300000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/ofertas_semana.jpg"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           Pneu Aro 14 Firestone F-600 175/65 R14 82T
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -5%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 308,66
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 324,90
             <br/>
             em até
             <span class="text-primary font-bold">
              8x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 40,61
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/carrefour/iphone16.php">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="iPhone 16 Pro Max 256GB e-Sim 5G Tela 6,9 Titânio Preto" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/182538150/image-0.jpg?v=638724822315630000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/FgSulesudeste.gif"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           iPhone 16 Pro Max 256GB e-Sim 5G Tela 6,9 Titânio Preto
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <span class="text-sm text-light text-muted-foreground line-through">
              R$ 8.799,00
             </span>
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -14%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 7.595,25
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 7.995,00
             <br/>
             em até
             <span class="text-primary font-bold">
              12x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 666,25
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/carrefour/iphone.php">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="iPhone 16 128GB 5G Branco Tela 6,1 Câmera 48MP" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/178840293/iphone-16-white-128gb-mye93bra-1.jpg?v=638670090171700000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/ofertas_semana.jpg"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           iPhone 16 128GB 5G Branco Tela 6,1 Câmera 48MP
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <span class="text-sm text-light text-muted-foreground line-through">
              R$ 5.706,70
             </span>
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -23%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 4.399,90
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 4.999,89
             <br/>
             em até
             <span class="text-primary font-bold">
              15x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 333,32
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/carrefour/notebook.php">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="Notebook Lenovo IdeaPad 1 15IAU7 82VY000QBR Intel CORE I5 8GB 512 GB SSD Tela 15.6 Polegadas Windows 11 Prata" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/138499448/notebook-lenovo-ideapad-1-15iau7-intel-core-i5-1235u-8gb-512ssd-15.jpg?v=638452629589200000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/retire_loja.jpg"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           Notebook Lenovo IdeaPad 1 15IAU7 82VY000QBR Intel CORE I5 8GB 512 GB SSD Tela 15.6 Polegadas Windows 11 Prata
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <span class="text-sm text-light text-muted-foreground line-through">
              R$ 3.554,44
             </span>
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -18%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 2.899,00
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 3.221,11
             <br/>
             em até
             <span class="text-primary font-bold">
              15x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 214,74
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/cadeirinha-para-auto-maximus-galzerano-0-a-25kg-preto-3633101/p">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="Cadeirinha para Auto Maximus Galzerano 0 a 25kg Preto" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/191087507/cadeirinha-para-auto-maximus-galzerano-0-a-25kg-preto-1.jpg?v=638816137452300000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/ofertas_semana.jpg"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           Cadeirinha para Auto Maximus Galzerano 0 a 25kg Preto
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <span class="text-sm text-light text-muted-foreground line-through">
              R$ 350,40
             </span>
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -12%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 309,00
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 318,56
             <br/>
             em até
             <span class="text-primary font-bold">
              15x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 21,23
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/fritadeira-eletrica-air-fryer-mondial-4l-afn40bi-1500w-pretoinox-110v-6438709/p">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="Fritadeira Elétrica Air Fryer Mondial 4L AFN-40-BI 1500W Preto/Inox 110V" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/185571001/6438709_1.jpg.jpg?v=638755804378100000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/flag_promo15.gif"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           Fritadeira Elétrica Air Fryer Mondial 4L AFN-40-BI 1500W Preto/Inox 110V
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <span class="text-sm text-light text-muted-foreground line-through">
              R$ 329,00
             </span>
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -24%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 249,00
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 249,00
             <br/>
             em até
             <span class="text-primary font-bold">
              15x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 16,60
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/apple-iphone-16-pro-128gb-com-ia-novo-mp939618546/p">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="Apple iPhone 16 Pro 128GB com IA Novo" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/182570538/image-0.jpg?v=638725524138500000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/FgSulesudeste.gif"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           Apple iPhone 16 Pro 128GB com IA Novo
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -5%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 6.459,05
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 6.799,00
             <br/>
             em até
             <span class="text-primary font-bold">
              12x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 566,58
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
        <a class="border rounded-lg border-[#f2f2f2] p-2 cursor-pointer overflow-hidden hover:shadow-md snap-start flex flex-col gap-4" data-discover="true" data-testid="search-product-card" href="/rack-retro-madesa-reims-para-tv-ate-75-polegadas-pes-de-madeira-branco-mp922496974/p">
         <div class="">
          <div class="flex justify-between items-center h-6">
           <div data-testid="product-badges">
           </div>
          </div>
          <div class="relative">
           <div class="flex justify-center mt-1 h-40">
            <img alt="Rack Retrô Madesa Reims para TV até 75 Polegadas, Pés de Madeira - Branco" class="max-h-40 object-contain w-full" loading="lazy" src="https://carrefourbr.vtexassets.com/arquivos/ids/141938978/81abb870a84f447d9779a85bcfa61679.jpg?v=638495846878470000&amp;quality=8"/>
           </div>
           <div class="absolute bottom-[-10px] left-0 w-full">
            <div class="flex p-2 items-center w-full justify-center">
             <img alt="Selo promocional" class="h-[20px] w-full max-w-[200px] object-cover" src="https://carrefourbr.vtexassets.com/arquivos/sudeste-rs.gif"/>
            </div>
           </div>
          </div>
         </div>
         <div class="">
          <h2 class="text-xs leading-4 text-[#333] text-left my-3 truncate-text h-12">
           Rack Retrô Madesa Reims para TV até 75 Polegadas, Pés de Madeira - Branco
          </h2>
          <div class="h-32">
           <div class="mt-4">
            <div class="flex items-center gap-2 h-5">
             <div class="bg-[#ffd21f] text-black font-bold text-xs rounded-md text-center w-12">
              -15%
             </div>
            </div>
            <span class="text-base font-bold text-primary">
             R$ 385,89
            </span>
           </div>
           <div>
            <p class="text-black font-bold text-xs mb-1">
             no Pix, 1x no cartão
            </p>
            <p class="text-black text-xs">
             ou R$ 453,99
             <br/>
             em até
             <span class="text-primary font-bold">
              11x
             </span>
             de
             <span class="text-primary font-bold">
              R$ 41,27
             </span>
             sem juros
            </p>
           </div>
          </div>
         </div>
        </a>
       </div>
       <button aria-label="Próximo item" class="absolute btn-circle bg-transparent top-1/2 transform -translate-y-1/2 bg-white hover:border-primary hover:shadow-md hover:shadow-primary transition-shadow -right-3" type="button">
        <svg class="-rotate-90" fill="#1E5BC6" height="20" viewbox="0 0 15 15" width="20" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
         </path>
        </svg>
       </button>
      </div>
     </div>
    </div>
    <div class="mt-4">
     <a href="/colecao/27953?map=productClusterIds&amp;order=OrderByTopSaleDESC#crfimt=home|shop|timer|sinal-verde_Games + Acessórios _4p_05-09-a-07-09|">
      <img class="w-full aspect-[123/32]" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/70dca319-f5b8-4581-8896-b9fbc7a63acb___af118c5d1676e2fb2b92c4e92dd0d699.png?quality=8"/>
     </a>
    </div>
    <div class="my-6">
     <div class="flex items-center justify-between relative py-2 mb-5">
      <div class="flex flex-row items-center">
       <div class="w-1 h-9 rounded-lg bg-default mr-2">
       </div>
       <h3 class="text-base text-default-dark font-bold flex">
        <span>
         Mercado e Shopping
        </span>
       </h3>
      </div>
     </div>
     <div>
      <div class="relative flex justify-center items-center flex-col w-full">
       <button aria-label="Item Anterior" class="absolute btn-circle bg-transparent top-1/2 transform -translate-y-1/2 bg-white hover:border-primary hover:shadow-md hover:shadow-primary transition-shadow -left-3" type="button">
        <svg class="rotate-90" fill="#1E5BC6" height="20" viewbox="0 0 15 15" width="20" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
         </path>
        </svg>
       </button>
       <div class="grid grid-container w-full snap-x snap-mandatory scroll-smooth grid-flow-col grid-rows-2 pt-4" style="--gap: 2rem; --xs-col-size: calc((100% / 2) - (var(--gap, 1rem) * (2 - 1) / 2)); --sm-col-size: calc((100% / 3) - (var(--gap, 1rem) * (3 - 1) / 3)); --md-col-size: calc((100% / 4) - (var(--gap, 1rem) * (4 - 1) / 4)); --lg-col-size: calc((100% / 8) - (var(--gap, 1rem) * (8 - 1) / 8));">
        <a class="flex flex-col items-center snap-start" href="https://www.carrefour.com.br/cupons#crfimt=home|shop|galeria|esporte_260525|1">
         <img alt="ver todos os produtos de Cupons" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/d7da8e92-174f-4983-8d94-aa339d5f331d___92e7a9952b0833d1af8336b3cf6d892a.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Cupons
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="/retire-na-loja#crfimt=home|shop|galeria|retire_na_loja_260525|2">
         <img alt="ver todos os produtos de Retire na Loja" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/e9c74790-857b-44a7-888b-02d72630baaa___dd6bacf116701b7eb633ae7f98f8a729.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Retire na Loja
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="/colecao/17812/?map=productClusterIds#crfimt=home|shop|galeria|frete_gratis_281123|3">
         <img alt="ver todos os produtos de Frete Grátis" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/10dae474-b778-4ca2-a280-280938c40be6___34a4e220c19873d6172c245e2b588178.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Frete Grátis
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href=" https://www.carrefoursolucoes.com.br/faca-seu-cartao-carrefour?utm_source=ecomm&amp;utm_medium=banner&amp;utm_campaign=crf_conversao_ecom&amp;utm_term=mar-aberto&amp;utm_content=banner1">
         <img alt="ver todos os produtos de Cartão Carrefour" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/12b582e5-8450-4bfa-9849-a73c156a9052___c52dbb295a8f99a155fd35b4a23c880f.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Cartão Carrefour
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="/wl/giftcard#crfimt=home|shop|galeria|giftcard_280525|">
         <img alt="ver todos os produtos de Gift Card" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/9c94378b-5b35-4f53-9eea-ae34acfcb441___aac3ceef60b53b684dc46f2692b12e8a.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Gift Card
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="mercado.php">
         <img alt="ver todos os produtos de Mercado" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/64ef38af-cba9-4d81-a9e9-ab4c67ec6d82___bc56eef282a632c78ad4532ce00f98ee.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Mercado
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="drogaria.php">
         <img alt="ver todos os produtos de Drogarias" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/9c658b21-afa6-4e6e-b54f-4fae675c758d___53c31159e337713e5b940494995baa6e.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Drogarias
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="/importados#crfimt=home|shop|galeria|importados_260525|4">
         <img alt="ver todos os produtos de Compras Internacionais" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/d226913a-6e1e-480c-b711-2ba37fd839cc___a7e05bd13534b371e37a6e60d9311d38.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Compras Internacionais
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="https://www.carrefour.com.br/utilidades-domesticas/?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|ud_260525|7">
         <img alt="ver todos os produtos de Utilidades" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/e9b6d671-c3c6-4672-bd08-e129b31575b8___1e9e1764534b54a3be237cc9778b5486.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Utilidades
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="https://www.carrefour.com.br/eletroportateis/?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|eletroportateis_281123|8">
         <img alt="ver todos os produtos de Eletroportáteis" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/79688f03-2ef6-468c-93bd-63576b35b7b6___171f8858392b4b26f635914fa72516b7.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Eletroportáteis
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="/wl/mundo-gamer#crfimt=home|shop|galeria|mercado_260525|10">
         <img alt="ver todos os produtos de Games" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/6c36530d-5795-4f2f-b82b-357501e1ff18___b79447b7323f47cd9b71403288b69826.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Games
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="https://www.carrefour.com.br/eletrodomesticos?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|eletrodomesticos_260525|11">
         <img alt="ver todos os produtos de Eletrodomésticos" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/11140aa4-8a9d-4441-94d1-461ea0233bba___dce4824af06c7cb77dee366ae82e6cf0.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Eletrodomésticos
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="https://www.carrefour.com.br/cama-mesa-e-banho/?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|cameba_260525|12">
         <img alt="ver todos os produtos de Cama, Mesa e Banho" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/107143fc-6a0e-48bc-aa91-a0ec6a454a44___c64a406ff576439918d2b5e9c655bb2d.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Cama, Mesa e Banho
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="https://www.carrefour.com.br/mundo-bebe#crfimt=home|shop|galeria|mundo_bebe_260525|13">
         <img alt="ver todos os produtos de Bebês" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/08730557-c4ff-40f3-b55a-6401f35d6ba4___df5d077368db315a691c4032eb969b01.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Bebês
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="https://www.carrefour.com.br/informatica/?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|informatica_260525|15">
         <img alt="ver todos os produtos de Informática" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/b1398e72-153c-4c73-807b-5be3aba09e73___4e2279080e069b4b4cf01e2b55165f32.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Informática
         </span>
        </a>
        <a class="flex flex-col items-center snap-start" href="https://www.carrefour.com.br/audio?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|audio_4p_260525|6">
         <img alt="ver todos os produtos de Áudio" class="w-full h-auto aspect-square rounded-xl" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/223bc497-5f1f-42a2-8152-b078142ff0d9___6c058552a6b419b99b01be186a1a28c9.png?quality=8"/>
         <span class="mt-2 font-bold text-sm text-center">
          Áudio
         </span>
        </a>
       </div>
       <button aria-label="Próximo item" class="absolute btn-circle bg-transparent top-1/2 transform -translate-y-1/2 bg-white hover:border-primary hover:shadow-md hover:shadow-primary transition-shadow -right-3" type="button">
        <svg class="-rotate-90" fill="#1E5BC6" height="20" viewbox="0 0 15 15" width="20" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
         </path>
        </svg>
       </button>
      </div>
     </div>
    </div>
    <div class="w-full my-4">
     <div class="flex items-center justify-between relative py-2 mb-5">
      <div class="flex flex-row items-center">
       <div class="w-1 h-9 rounded-lg bg-default mr-2">
       </div>
       <a href="https://www.carrefour.com.br/#crfimt=home|shop|botao|3p_161122|1">
        <h3 class="text-base text-default-dark font-bold flex">
         <span>
          Parceiros Carrefour
         </span>
         <svg class="fill-default w-6 -rotate-90" fill="#1E5BC6" viewbox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
          <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
          </path>
         </svg>
        </h3>
       </a>
      </div>
     </div>
     <div>
      <div class="relative flex justify-center items-center flex-col w-full">
       <button aria-label="Item Anterior" class="absolute btn-circle bg-transparent top-1/2 transform -translate-y-1/2 bg-white hover:border-primary hover:shadow-md hover:shadow-primary transition-shadow -left-3" type="button">
        <svg class="rotate-90" fill="#1E5BC6" height="20" viewbox="0 0 15 15" width="20" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
         </path>
        </svg>
       </button>
       <div class="grid grid-container w-full snap-x snap-mandatory scroll-smooth grid-flow-col relative" style="--gap: 1rem; --xs-col-size: calc((100% / 2) - (var(--gap, 1rem) * (2 - 1) / 2)); --sm-col-size: calc((100% / 3) - (var(--gap, 1rem) * (3 - 1) / 3)); --md-col-size: calc((100% / 4) - (var(--gap, 1rem) * (4 - 1) / 4)); --lg-col-size: calc((100% / 6) - (var(--gap, 1rem) * (6 - 1) / 6));">
        <a class="snap-start aspect-[128/170]" data-discover="true" href="/colecao/27953?map=productClusterIds#crfimt=home|shop|mosaico|institucional_Games_1p_22-08-a-11-09|1">
         <img class="w-full object-cover rounded-[8px]" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/168260ef-2224-422e-999f-b3124c1546e5___36b2e0fb627b00ea15b96c13ba840625.png?quality=8"/>
        </a>
        <a class="snap-start aspect-[128/170]" data-discover="true" href="/colecao/15161?map=productClusterIds#crfimt=home|shop|mosaico|institucional_PGC_1p_22-08-a-11-09|2">
         <img class="w-full object-cover rounded-[8px]" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/eb7b3e71-f79d-4836-9ec2-6cd1d6aaaf46___f0c6b168dd2a99cdb1007fde43feea64.png?quality=8"/>
        </a>
        <a class="snap-start aspect-[128/170]" data-discover="true" href="/colecao/26749?map=productClusterIds#crfimt=home|shop|mosaico|institucional__1p_22-08-a-11-09|3">
         <img class="w-full object-cover rounded-[8px]" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/203c6a66-cf5d-40e8-9b55-7939735b2027___89c988a1080c7e8bd203e509c1cea4bf.png?quality=8"/>
        </a>
        <a class="snap-start aspect-[128/170]" data-discover="true" href="/colecao/28181?map=productClusterIds#crfimt=home|shop|mosaico|institucional_Clima (leveros)_1p_22-08-a-11-09|4">
         <img class="w-full object-cover rounded-[8px]" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/10d3385c-7c33-4f31-8862-54ac9c28b34e___55bf25fad6ff3549d2baf0bca39da5f0.png?quality=8"/>
        </a>
        <a class="snap-start aspect-[128/170]" data-discover="true" href="/colecao/6232?map=productClusterIds#crfimt=home|shop|mosaico|institucional_Audio_1p_22-08-a-11-09|5">
         <img class="w-full object-cover rounded-[8px]" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/c6f2744b-6f1c-4330-98d0-d47d2a8baf48___d15b207bf0d1ddbae707753ffd3b4759.png?quality=8"/>
        </a>
        <a class="snap-start aspect-[128/170]" data-discover="true" href="/colecao/28205?map=productClusterIds#crfimt=home|shop|mosaico|institucional_linha branca_1p_22-08-a-11-09|6">
         <img class="w-full object-cover rounded-[8px]" loading="lazy" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/996c9906-bf12-4f6d-9ef7-c5b9ae8c8842___4a5ea9a9ef19f4462fec46c1841a8597.png?quality=8"/>
        </a>
       </div>
       <button aria-label="Próximo item" class="absolute btn-circle bg-transparent top-1/2 transform -translate-y-1/2 bg-white hover:border-primary hover:shadow-md hover:shadow-primary transition-shadow -right-3" type="button">
        <svg class="-rotate-90" fill="#1E5BC6" height="20" viewbox="0 0 15 15" width="20" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
         </path>
        </svg>
       </button>
      </div>
     </div>
    </div>
    <div class="my-7">
     <div class="grid gap-4 grid-cols-1 md:grid-cols-2">
      <div class="bg-white rounded-md shadow-lg">
       <div class="bg-primary py-3 md:py-4 px-7 rounded-t-lg">
        <a aria-label="ver mais produtos de TV &amp; Vídeo" class="flex justify-between items-center text-white" href="https://www.carrefour.com.br/colecao/1560?map=productClusterIds#crfimt=home|shop|vitrine-1|tvs_062025|1">
         <span class="text-base">
          TV &amp; Vídeo
         </span>
         <span class="text-sm bg-[#0972EC] py-2 px-5 rounded-3xl">
          veja mais
         </span>
        </a>
       </div>
      </div>
      <div class="bg-white rounded-md shadow-lg">
       <div class="bg-primary py-3 md:py-4 px-7 rounded-t-lg">
        <a aria-label="ver mais produtos de Móveis" class="flex justify-between items-center text-white" href="https://www.carrefour.com.br/colecao/15123?map=productClusterIds#crfimt=home|shop|vitrine-2|moveis_062025|2">
         <span class="text-base">
          Móveis
         </span>
         <span class="text-sm bg-[#0972EC] py-2 px-5 rounded-3xl">
          veja mais
         </span>
        </a>
       </div>
      </div>
      <div class="bg-white rounded-md shadow-lg">
       <div class="bg-primary py-3 md:py-4 px-7 rounded-t-lg">
        <a aria-label="ver mais produtos de Pneus" class="flex justify-between items-center text-white" href="https://www.carrefour.com.br/colecao/16204?map=productClusterIds#crfimt=home|shop|vitrine-3|pneus_062025|3">
         <span class="text-base">
          Pneus
         </span>
         <span class="text-sm bg-[#0972EC] py-2 px-5 rounded-3xl">
          veja mais
         </span>
        </a>
       </div>
      </div>
      <div class="bg-white rounded-md shadow-lg">
       <div class="bg-primary py-3 md:py-4 px-7 rounded-t-lg">
        <a aria-label="ver mais produtos de Smartphone" class="flex justify-between items-center text-white" href="https://www.carrefour.com.br/colecao/15124?map=productClusterIds#crfimt=home|shop|vitrine-4|Smartphones_062025|4">
         <span class="text-base">
          Smartphone
         </span>
         <span class="text-sm bg-[#0972EC] py-2 px-5 rounded-3xl">
          veja mais
         </span>
        </a>
       </div>
      </div>
     </div>
    </div>
    <div class="relative">
     <div class="my-6 flex justify-center">
      <button class="flex items-center text-primary text-md border rounded-md border-primary px-5 py-2 gap-2" type="button">
       <svg class="fill-primary" fill="none" height="20" width="20" xmlns="http://www.w3.org/2000/svg">
        <path d="M13.645 6.862L6.707 13.8l.665.665 6.938-6.938-.665-.665zM7.992 9.884A1.74 1.74 0 016.268 8.16c0-.94.784-1.724 1.724-1.724s1.725.784 1.725 1.724a1.72 1.72 0 01-1.725 1.724zm0-2.508a.776.776 0 00-.783.784c0 .439.345.784.783.784a.776.776 0 00.784-.784.776.776 0 00-.784-.784zM13.008 14.9a1.74 1.74 0 01-1.724-1.724c0-.94.784-1.724 1.724-1.724s1.724.783 1.724 1.724a1.72 1.72 0 01-1.724 1.724zm0-2.508a.776.776 0 00-.784.784c0 .439.345.784.784.784a.776.776 0 00.784-.784.776.776 0 00-.784-.784z" fill="#1E5BC6">
        </path>
        <path d="M10.5 20.668L7.21 18.035H3.133V13.96L.5 10.668l2.633-3.292V3.301H7.21L10.5.668l3.292 2.633h4.075v4.075l2.633 3.292-2.633 3.292v4.075h-4.075L10.5 20.668zm-6.426-3.574h3.448l2.978 2.383 2.978-2.383h3.449v-3.448l2.382-2.978-2.383-2.978V4.242h-3.448L10.5 1.859 7.522 4.242H4.074V7.69L1.69 10.668l2.383 2.978v3.448z" fill="#1E5BC6">
        </path>
       </svg>
       <div>
        Regras das promoções Carrefour
       </div>
      </button>
     </div>
    </div>
   </div>
   <img alt="chat com carina" class="rounded-full fixed right-0 bottom-0 cursor-pointer" src="https://statics.cloud.carrefour.com.br/nav/assets/carina-chat-CkJ_wzvl.png"/>
  </div>
  <footer class="text-text px-5 lg:px-0 mb-5 mt-12">
   <div class="flex flex-row max-w-default mx-auto snap-x snap-proximity overflow-auto pb-3 mt-3">
    <div class="w-60 flex flex-row items-center min-w-60 max-w-60 snap-center">
     <div class="w-1/4 rounded-full bg-white shadow-md items-center">
      <svg fill="none" viewbox="0 0 76 75" xmlns="http://www.w3.org/2000/svg">
       <g filter="url(#basket_svg__a)">
        <rect fill=" #fff" height="65" rx="32.5" width="65" x="5.5" y="2">
        </rect>
        <rect height="64" rx="32" stroke="#F2F2F2" width="64" x="6" y="2.5">
        </rect>
       </g>
       <path d="M38 36.215V40.6m-4.574-4.385V40.6m9.148-4.385V40.6m-12.578-9.864 4.574-7.671m11.435 7.671-4.574-7.671m6.861 12.055v8.767a2.15 2.15 0 0 1-.67 1.55 2.34 2.34 0 0 1-1.617.641h-16.01c-.606 0-1.188-.23-1.617-.642a2.15 2.15 0 0 1-.67-1.55V35.12m-2.287-4.384H50.58" stroke=" #E81E26" stroke-linecap=" round" stroke-miterlimit="10" stroke-width="1.5">
       </path>
       <defs>
        <filter color-interpolation-filters="sRGB" filterunits="userSpaceOnUse" height="75" id="basket_svg__a" width="75" x="0.5" y="0">
         <feflood flood-opacity="0" result=" BackgroundImageFix">
         </feflood>
         <fecolormatrix in=" SourceAlpha" values=" 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0">
         </fecolormatrix>
         <feoffset dy="3">
         </feoffset>
         <fegaussianblur stddeviation="2.5">
         </fegaussianblur>
         <fecolormatrix values=" 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.05 0">
         </fecolormatrix>
         <feblend in2=" BackgroundImageFix" result=" effect1_dropShadow">
         </feblend>
         <feblend in=" SourceGraphic" in2=" effect1_dropShadow" result=" shape">
         </feblend>
        </filter>
       </defs>
      </svg>
     </div>
     <div class="w-3/4 ml-4">
      <strong class="text-xs">
       Mercado Online
      </strong>
      <p class="text-xs">
       <a href="mercado.php">
        Faça compras de mercado online
        <!-- -->
        <span class="underline text-primary">
         aqui.
        </span>
       </a>
      </p>
     </div>
    </div>
    <div class="w-60 flex flex-row items-center min-w-60 max-w-60 snap-center">
     <div class="w-1/4 rounded-full bg-white shadow-md items-center">
      <svg fill="none" viewbox="0 0 76 75" xmlns="http://www.w3.org/2000/svg">
       <path d=" M52.539 23.306H24.906a2.07 2.07 0 0 0-2.073 2.072v19.343c0 1.145.928 2.073 2.073 2.073h27.633a2.07 2.07 0 0 0 2.072-2.073V25.378a2.07 2.07 0 0 0-2.072-2.072" fill=" #00A3BC">
       </path>
       <path d=" m35.526 29.821-4.554 4.231c-.644.518-.656.97-.328 1.3l.328.327 4.554 4.225a7.16 7.16 0 0 1-1.955-4.88 7.96 7.96 0 0 1 1.955-5.203m6.503 0c.41.699.633 1.49.65 2.3 0 .648-.65 1.626-1.3 1.626a1.4 1.4 0 0 1-1.3-1.3 1.67 1.67 0 0 1 .65-1.299v-.326c0-.649-.979-1.3-1.955-1.3-1.628 0-2.603 2.602-2.603 5.524s.65 5.53 2.603 5.53c.977 0 1.954-.649 1.954-1.3v-.327a2.4 2.4 0 0 1-.65-1.299 1.3 1.3 0 0 1 2.603 0v.327a6.1 6.1 0 0 1-.649 2.3l4.554-4.231a1.33 1.33 0 0 0 0-1.949z" fill=" #fff">
       </path>
       <defs>
        <filter color-interpolation-filters=" sRGB" filterunits="userSpaceOnUse" height="75" id=" card-carrefour_svg__a" width="75" x="0.5" y="0">
         <feflood flood-opacity="0" result="BackgroundImageFix">
         </feflood>
         <fecolormatrix in="SourceAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0">
         </fecolormatrix>
         <feoffset dy="3">
         </feoffset>
         <fegaussianblur stddeviation="2.5">
         </fegaussianblur>
         <fecolormatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.05 0">
         </fecolormatrix>
         <feblend in2="BackgroundImageFix" result="effect1_dropShadow">
         </feblend>
         <feblend in="SourceGraphic" in2="effect1_dropShadow" result="shape">
         </feblend>
        </filter>
       </defs>
      </svg>
     </div>
     <div class="w-3/4 ml-4">
      <strong class="text-xs">
       Cartão Carrefour
      </strong>
      <p class="text-xs">
       <a href="https://www.carrefour.com.br/cartao-carrefour">
        Use o cartão Carrefour e fique livre da anuidade.
        <!-- -->
        <span class="underline text-primary">
         Veja mais
        </span>
       </a>
      </p>
     </div>
    </div>
    <div class="w-60 flex flex-row items-center min-w-60 max-w-60 snap-center">
     <div class="w-1/4 rounded-full bg-white shadow-md items-center">
      <img alt="Retire na loja 02 Horas" loading="lazy" src="https://statics.cloud.carrefour.com.br/nav/assets/pick-up-in-store-two-hours-Be88zmcK.png"/>
     </div>
     <div class="w-3/4 ml-4">
      <strong class="text-xs">
       Retire na loja 02 Horas
      </strong>
      <p class="text-xs">
       <a href="https://www.carrefour.com.br/politica-de-retirada-cancelamento-trocas-e-devolucoes-retire-em-loja">
        Para que esperar? Compre no site e retire na loja.
        <!-- -->
        <span class="underline text-primary">
         Veja mais
        </span>
       </a>
      </p>
     </div>
    </div>
    <div class="w-60 flex flex-row items-center min-w-60 max-w-60 snap-center">
     <div class="w-1/4 rounded-full bg-white shadow-md items-center">
      <svg fill="none" viewbox="0 0 76 75" xmlns="http://www.w3.org/2000/svg">
       <path clip-rule=" evenodd" d=" m52.32 33.505.3.125.019-.004c1.701.688 4.861 1.977 4.861 4.667-.006 4.273-2.678 4.605-3.497 4.605a3 3 0 0 1-.457-.038 3.845 3.845 0 0 1-6.883-.3l-11.581-.087a3.836 3.836 0 0 1-7.19-.416 4.07 4.07 0 0 1-1.826-1.427 4.16 4.16 0 0 1-.3-4.06c.1-.485.726-2.75 1.67-5.403.102-.29-.055-.588-.4-.913-.343-.325-6.6-3.598-6.6-3.598a.7.7 0 0 1 .193-1.276.74.74 0 0 1 .551.06l6.557 3.483q.268.135.495.332l.311.275c1.158-.882 5.187-1.34 8.04-1.402h1.039a31 31 0 0 1 3.416.195c1.96.277 3.837.97 5.507 2.033l.337.208 2.085 1.123c.307.168.643.376.968.578.39.242.765.474 1.059.617l.282.137c.418.204.778.379 1.045.486Zm-21.74 9.051c.288.2.63.308.98.315a1.8 1.8 0 0 0 1.814-1.802 1.783 1.783 0 1 0-2.794 1.487m4.509-8.652h2.102l.044-.055h.044a7.34 7.34 0 0 1-1.34-3.754 28.4 28.4 0 0 0-4.586.624 1 1 0 0 0 0 .144q.026.223.087.438c.028.073.042.154.055.234.013.074.025.148.049.217q.065.221.156.433.151.422.415.782.12.174.276.319a2 2 0 0 0 .319.25.3.3 0 0 0 .08.044l.151.05.22.068.311.063.416.056c.085.027.173.028.269.03.08.001.168.002.263.02q.332.048.669.037m4.271-.762c.15.088.814.382 3.197.382l-.038.02c1.677 0 3.615-.136 5.186-.287l-.85-.476-.97-.55-1.27-.728a11.4 11.4 0 0 0-4.592-1.32l-.01-.002c-.642-.055-1.35-.117-2.073-.117.125 1.058.5 2.515 1.42 3.078m9.822 9.402c.289.203.63.315.983.324a1.81 1.81 0 0 0 1.833-1.783 1.79 1.79 0 1 0-2.816 1.46ZM21.73 32.36h2.779a.538.538 0 1 0 0-1.07H21.73a.537.537 0 0 0-.549.754.54.54 0 0 0 .55.316Zm2.396 1.971a.5.5 0 0 1 .044.207h.002a.54.54 0 0 1-.55.538h-4.3a.537.537 0 0 1-.55-.754.54.54 0 0 1 .55-.316h4.297a.54.54 0 0 1 .507.325m-.687 2.91a.537.537 0 0 0-.545-.539h-5.242a.538.538 0 1 0 0 1.07h5.243a.54.54 0 0 0 .545-.532h-.001Z" fill=" #E81E26" fill-rule=" evenodd">
       </path>
       <defs>
        <filter color-interpolation-filters=" sRGB" filterunits="userSpaceOnUse" height="75" id=" car_svg__a" width="75" x="0.5" y="0">
         <feflood flood-opacity="0" result="BackgroundImageFix">
         </feflood>
         <fecolormatrix in="SourceAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0">
         </fecolormatrix>
         <feoffset dy="3">
         </feoffset>
         <fegaussianblur stddeviation="2.5">
         </fegaussianblur>
         <fecolormatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.05 0">
         </fecolormatrix>
         <feblend in2="BackgroundImageFix" result="effect1_dropShadow">
         </feblend>
         <feblend in="SourceGraphic" in2="effect1_dropShadow" result="shape">
         </feblend>
        </filter>
       </defs>
      </svg>
     </div>
     <div class="w-3/4 ml-4">
      <strong class="text-xs">
       Retire de carro
      </strong>
      <p class="text-xs">
       Compre pelo site e retire em uma loja sem sair do carro.
      </p>
     </div>
    </div>
    <div class="w-60 flex flex-row items-center min-w-60 max-w-60 snap-center">
     <div class="w-1/4 rounded-full bg-white shadow-md items-center">
      <svg fill="none" viewbox="0 0 76 75" xmlns="http://www.w3.org/2000/svg">
       <path d=" M35.797 37.267a19.4 19.4 0 0 1-1.166 3.901 30 30 0 0 1-2.865 4.574 1.282 1.282 0 0 0 .605 2.141c.907.296 1.506-.399 2.026-.997a35 35 0 0 0 3.024-4.47 22 22 0 0 0 1.12-2.699 25 25 0 0 0-2.747-2.45" fill=" #E81E26">
       </path>
       <path d=" m50.91 41.168-2.024-6.485a.15.15 0 0 0-.18-.097l-1.136.359-1.041-1.38a1.1 1.1 0 0 0-.335-.603 22 22 0 0 1-2.57-2.341c-.932-1.101-1.32-2.535-1.918-3.448-.43-.672-1.845-1.93-4.38-.993a10.04 10.04 0 0 0-4.127 3.103 7.87 7.87 0 0 0-1.779 4.512q.008.307.08.605l-.878 1.083-1.346-.478a.15.15 0 0 0-.188.084l-2.275 6.412a.15.15 0 0 0 .09.187l5.238 1.857a.15.15 0 0 0 .187-.09l2.269-6.405a.14.14 0 0 0-.037-.157.2.2 0 0 0-.048-.03l-1.088-.387-.185-1.36c.25-.225.406-.537.435-.872.1-1.11.46-2.182 1.053-3.127a5.7 5.7 0 0 1 1.76-1.627 16.1 16.1 0 0 0-1.01 4.156 3.83 3.83 0 0 0 1.518 3.393 12.97 12.97 0 0 1 4.038 4.84 14.6 14.6 0 0 1 1.022 5.087 1.246 1.246 0 0 0 1.64.944c.756-.188 1.045-.799.98-1.814a24.8 24.8 0 0 0-1.049-5.686c-.737-2.142-3.508-5.68-3.508-5.68.344-1.368.897-3.902.897-3.902a6.4 6.4 0 0 0 1.113 1.875c.676.688 1.444 1.28 2.28 1.761q.224.117.466.188l-.254 1.21-1.21.38a.146.146 0 0 0-.096.18l2.02 6.496a.145.145 0 0 0 .18.097l5.305-1.65a.145.145 0 0 0 .097-.18l-.007-.017Zm-19.342-5.366.479-.605a.8.8 0 0 0 .32.121l.133.83zm14.307-1.21q.108-.052.205-.12l.605.785-.992.309zm-5.583-9.211a2.3 2.3 0 0 0 1.494-.605 3.02 3.02 0 0 0 .538-3.92 2.42 2.42 0 0 0-1.952-.859 3.02 3.02 0 0 0-1.936.671c-1.15.987-1.21 2.293-.157 3.59a2.66 2.66 0 0 0 2.013 1.123" fill=" #E81E26">
       </path>
       <defs>
        <filter color-interpolation-filters=" sRGB" filterunits="userSpaceOnUse" height="75" id=" client_svg__a" width="75" x="0.5" y="0">
         <feflood flood-opacity="0" result="BackgroundImageFix">
         </feflood>
         <fecolormatrix in="SourceAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0">
         </fecolormatrix>
         <feoffset dy="3">
         </feoffset>
         <fegaussianblur stddeviation="2.5">
         </fegaussianblur>
         <fecolormatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.05 0">
         </fecolormatrix>
         <feblend in2="BackgroundImageFix" result="effect1_dropShadow">
         </feblend>
         <feblend in="SourceGraphic" in2="effect1_dropShadow" result="shape">
         </feblend>
        </filter>
       </defs>
      </svg>
     </div>
     <div class="w-3/4 ml-4">
      <strong class="text-xs">
       Retire na loja
      </strong>
      <p class="text-xs">
       <a href="https://www.carrefour.com.br/politica-de-retirada-cancelamento-trocas-e-devolucoes-retire-em-loja">
        Para que esperar? Compre no site e retire na loja.
        <!-- -->
        <span class="underline text-primary">
         Veja mais
        </span>
       </a>
      </p>
     </div>
    </div>
    <div class="w-60 flex flex-row items-center min-w-60 max-w-60 snap-center">
     <div class="w-1/4 rounded-full bg-white shadow-md items-center">
      <svg fill="none" viewbox="0 0 76 75" xmlns="http://www.w3.org/2000/svg">
       <g filter="url(#bags_svg__a)">
        <rect fill=" #fff" height="65" rx="32.5" width="65" x="5.5" y="2">
        </rect>
        <rect height="64" rx="32" stroke="#F2F2F2" width="64" x="6" y="2.5">
        </rect>
       </g>
       <path clip-rule=" evenodd" d=" m52.829 26.107 1.296 14.597a.2.2 0 0 1 .005.058 3.225 3.225 0 0 1-3.396 3.014H39.412a3.225 3.225 0 0 1-3.396-3.014q0-.018.003-.033l.003-.025 1.296-14.597a.62.62 0 0 1 .619-.568h2.666a4.47 4.47 0 0 1 8.94 0h2.667a.623.623 0 0 1 .619.568m-5.5-2.799a3.221 3.221 0 0 0-5.476 2.232H48.3a3.23 3.23 0 0 0-.97-2.232Z" fill=" #E81E26" fill-rule=" evenodd" opacity="0.5">
       </path>
       <path clip-rule="evenodd" d="m39.646 28.742 1.296 14.598a.2.2 0 0 1 .006.058 3.226 3.226 0 0 1-3.397 3.014H26.23a3.225 3.225 0 0 1-3.396-3.014q0-.018.003-.033l.003-.025 1.296-14.598a.62.62 0 0 1 .619-.567h2.666a4.47 4.47 0 0 1 8.94 0h2.667a.623.623 0 0 1 .619.567Zm-5.5-2.798a3.22 3.22 0 0 0-5.476 2.232h6.446a3.23 3.23 0 0 0-.97-2.232" fill="#E81E26" fill-rule="evenodd">
       </path>
       <defs>
        <filter color-interpolation-filters="sRGB" filterunits="userSpaceOnUse" height="75" id="bags_svg__a" width="75" x="0.5" y="0">
         <feflood flood-opacity="0" result=" BackgroundImageFix">
         </feflood>
         <fecolormatrix in=" SourceAlpha" values=" 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0">
         </fecolormatrix>
         <feoffset dy="3">
         </feoffset>
         <fegaussianblur stddeviation="2.5">
         </fegaussianblur>
         <fecolormatrix values=" 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.05 0">
         </fecolormatrix>
         <feblend in2=" BackgroundImageFix" result=" effect1_dropShadow">
         </feblend>
         <feblend in=" SourceGraphic" in2=" effect1_dropShadow" result=" shape">
         </feblend>
        </filter>
       </defs>
      </svg>
     </div>
     <div class="w-3/4 ml-4">
      <strong class="text-xs">
       Receba em casa
      </strong>
      <p class="text-xs">
       <a href="https://www.carrefour.com.br/politica-de-entregas">
        Compre pelo site e receba no conforto de sua casa.
        <!-- -->
        <span class="underline text-primary">
         Veja mais
        </span>
       </a>
      </p>
     </div>
    </div>
   </div>
   <div class="max-w-default mx-auto text-center my-5">
    <div class="inline-block">
     <a href="https://api.whatsapp.com/send?phone=5591993450778&amp;text=Ol%C3%A1!%2C%20assistente%20virtual%20do%20Carrefour.%20Preciso%20de%20ajuda">
      <img alt="Fale com a Carina" class="w-179 h-149 mx-auto hidden lg:block" loading="lazy" src="https://statics.cloud.carrefour.com.br/nav/assets/carina-full-DFsFUPxR.jpg"/>
      <img alt="Ajuda? Fale com a Carina" class="w-179 h-149 mx-auto lg:hidden" loading="lazy" src="https://statics.cloud.carrefour.com.br/nav/assets/carina-mobile-D1CV3xWD.png"/>
     </a>
    </div>
   </div>
   <div class="max-w-default mx-auto flex flex-col md:flex-row-reverse flex-wrap">
    <div class="grid grid-cols-4 auto-rows-auto p-2 lg:gap-x-1 lg:gap-y-10 order-1 md:flex-1 md:basis-0">
     <div class="col-span-full md:col-span-1">
      <section class="accordion">
       <div class="tab">
        <input id="Atendimentos" name="accordion-1" type="checkbox"/>
        <label class="tab__label" for="Atendimentos">
         <span>
          <span class="text-base lg:font-bold text-center md:mb-4">
           Atendimentos
          </span>
         </span>
         <svg class="accordion-tab__arrow" fill="#1E5BC6" viewbox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
          <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
          </path>
         </svg>
        </label>
        <div class="tab__content undefined">
         <div class="text-text">
          <ul>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/account#crfimt=home|shop|rodape|Minha-conta|26062024|1">
             Minha Conta
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/account/#orders#crfimt=home|shop|rodape|Meus-pedidos|26062024|2">
             Meus pedidos
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/localizador-de-lojas#crfimt=home|shop|rodape|Encontre-uma-loja|26062024|3">
             Encontre uma loja
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/atendimento#crfimt=home|shop|rodape|Central-de-Atendimento|26062024|4">
             Central de Atendimento
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://aquisicao.carrefoursolucoes.com.br/?utm_source=ecom&amp;utm_medium=footer-shopping&amp;utm_campaign=fluxo_aquis_banco/cartao-carrefour">
             Cartão Carrefour
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/marketplace/faq#crfimt=home|shop|rodape|Perguntas-frequentes|26062024|14">
             Perguntas frequentes
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/marketplace/denunciar-produtos#crfimt=home|shop|rodape|Perguntas-frequentes|26062024|6">
             Denunciar Produtos Marketplace
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.consumidor.gov.br/#crfimt=home|shop|rodape|Consumidor.gov|26062024|8">
             Consumidor.gov
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/a0e37bd3-5e94-4595-b858-7418be7f2d39___c2e738e3c9eef609f5b4cb54afdbf0d8.pdf">
             Compromisso Carrefour
            </a>
           </li>
          </ul>
         </div>
        </div>
       </div>
      </section>
     </div>
     <div class="col-span-full md:col-span-1">
      <section class="accordion">
       <div class="tab">
        <input id="Serviços" name="accordion-1" type="checkbox"/>
        <label class="tab__label" for="Serviços">
         <span>
          <span class="text-base lg:font-bold text-center md:mb-4">
           Serviços
          </span>
         </span>
         <svg class="accordion-tab__arrow" fill="#1E5BC6" viewbox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
          <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
          </path>
         </svg>
        </label>
        <div class="tab__content undefined">
         <div class="text-text">
          <ul>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/account#/lists#crfimt=home|shop|rodape|Meus-favoritos|26062024|10">
             Meus favoritos
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/servicos/garantia-estendida#crfimt=home|shop|rodape|Garantia-Estendida|26062024|11">
             Garantia Estendida
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/marketplace#crfimt=home|shop|rodape|marktplace|26062024|12">
             Marketplace
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/marketplace/universidade#crfimt=home|shop|rodape|Apoio-ao-seller|26062024|12">
             Apoio ao seller
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/marketplace#crfimt=home|shop|rodape|Institucional|26062024|13">
             Institucional
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/marketplace/faq#crfimt=home|shop|rodape|Perguntas-frequentes|26062024|14">
             Perguntas frequentes
            </a>
           </li>
          </ul>
         </div>
        </div>
       </div>
      </section>
     </div>
     <div class="col-span-full md:col-span-1 hidden md:block">
      <section class="accordion">
       <div class="tab">
        <input id="Institucional" name="accordion-1" type="checkbox"/>
        <label class="tab__label" for="Institucional">
         <span>
          <span class="text-base lg:font-bold text-center md:mb-4">
           Institucional
          </span>
         </span>
         <svg class="accordion-tab__arrow" fill="#1E5BC6" viewbox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
          <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
          </path>
         </svg>
        </label>
        <div class="tab__content undefined">
         <div class="text-text">
          <ul>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.grupocarrefourbrasil.com.br/">
             Grupo Carrefour
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/trabalhe-conosco#crfimt=home|shop|rodape|Trabalhe-conosco|26062024|16">
             Trabalhe conosco
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://carrefourbr.vteximg.com.br/arquivos/politicapdf.pdf#crfimt=home|shop|rodape|Diversidade|26062024|17">
             Diversidade
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://cybercook.com.br/#crfimt=home|shop|rodape|CyberCook|26062024|18">
             CyberCook
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/blog/dica-amiga#crfimt=home|shop|rodape|Blog-Dica-Amiga|26062024|19">
             Blog Dica Amiga
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/afroempreendedores#crfimt=home|shop|rodape|Afroempreendedores|26062024|20">
             Afroempreendedores
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/mapa-do-site#crfimt=home|shop|rodape|Mapa-do-Site|26062024|21">
             Mapa do Site
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/produtos-carrefour#crfimt=home|shop|rodape|Garantia-de-Origem|26062024|22">
             Garantia de Origem
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/black-friday#crfimt=home|shop|rodape|Black-Friday|26062024|23">
             Black Friday
            </a>
           </li>
          </ul>
         </div>
        </div>
       </div>
      </section>
     </div>
     <div class="col-span-full md:col-span-1">
      <section class="accordion">
       <div class="tab">
        <input id="Políticas Carrefour" name="accordion-1" type="checkbox"/>
        <label class="tab__label" for="Políticas Carrefour">
         <span>
          <span class="text-base lg:font-bold text-center md:mb-4">
           Políticas Carrefour
          </span>
         </span>
         <svg class="accordion-tab__arrow" fill="#1E5BC6" viewbox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
          <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
          </path>
         </svg>
        </label>
        <div class="tab__content undefined">
         <div class="text-text">
          <ul>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://carrefour.com.br/politica-de-entregas">
             Política de entregas
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/guia-de-seguranca#crfimt=home|shop|rodape|Guia-de-Seguran%C3%A7a|26062024|25">
             Guia de Segurança
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/politica-de-cancelamento-e-ressarcimento#crfimt=home|shop|rodape|Pol%C3%ADtica-de-Cancelamento-e-Ressarcimento|26062024|26">
             Política de Cancelamento e Ressarcimento
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/politica-de-retirada-cancelamento-trocas-e-devolucoes-retire-em-loja#crfimt=home|shop|rodape|Politica-Retire-na-Loja---Nao-Alimentar|26062024|27">
             Política Retire na Loja - Não Alimentar
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/politica-de-produtos-proibidos#crfimt=home|shop|rodape|Politica-de-Produtos-Proibidos-E-Commerce-Carrefour|26062024|28">
             Política de Produtos Proibidos E-Commerce Carrefour
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/termo-de-instalacoes-pneus#crfimt=home|shop|rodape|Pol%C3%ADtica-de-instalacao-de-pneus|26062024|29">
             Política de instalação de pneus
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/termos-de-uso#crfimt=home|shop|rodape|Termos-de-Uso|26062024|30">
             Termos de Uso
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/central-de-privacidade#crfimt=home|shop|rodape|Central-de-Privacidade|26062024|31">
             Central de Privacidade
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/institucional/politicas-carrefour/politica-de-privacidade-carrefour#crfimt=home|shop|rodape|Pol%C3%ADtica-de-Privacidade|26062024|32">
             Política de Privacidade
            </a>
           </li>
           <li class="py-2 text-sm">
            <a class="text-text-light hover:text-text hover:underline" href="https://www.carrefour.com.br/politica-de-uso-repressao-e-prevencao-a-venda-de-produtos-ilegais#crfimt=home|shop|rodape|Politica-de-Uso-e-de-Repressao-e-Prevencao-a-Venda-de-Produtos-Ilegais|26062024|33">
             Política de Uso e de Repressão e Prevenção à Venda de Produtos Ilegais
            </a>
           </li>
          </ul>
         </div>
        </div>
       </div>
      </section>
     </div>
     <div class="col-span-full md:col-span-1 block md:hidden">
      <section class="accordion">
       <div class="tab">
        <input id="accordion-payment-methods" name="accordion-1" type="checkbox"/>
        <label class="tab__label" for="accordion-payment-methods">
         <span>
          <span class="text-base lg:font-bold text-center md:mb-4">
           Formas de Pagamento
          </span>
         </span>
         <svg class="accordion-tab__arrow" fill="#1E5BC6" viewbox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
          <path clip-rule="evenodd" d="M4.182 6.182a.45.45 0 0 1 .636 0L7.5 8.864l2.682-2.682a.45.45 0 0 1 .636.636l-3 3a.45.45 0 0 1-.636 0l-3-3a.45.45 0 0 1 0-.636">
          </path>
         </svg>
        </label>
        <div class="tab__content undefined">
         <div class="lg:block flex mt-5">
          <div class="max-w-[50%] lg:max-w-fit">
           <span class="text-xs">
            Crédito
           </span>
           <div class="flex flex-wrap items-center">
            <div class="w-8 m-1" title="Mastercard">
             <img alt="Mastercard" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/1bd6e0e1-589a-464c-ae5a-6d7338ba8a11___172a42e72a11a69986c163db638da364.svg"/>
            </div>
            <div class="w-8 m-1" title="Visa">
             <img alt="Visa" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/0590601c-3995-4177-965a-60af64e4527b___d75c2d1e21210c45879cb2c0a7ad4490.svg"/>
            </div>
            <div class="w-8 m-1" title="Elo">
             <img alt="Elo" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ea1a6930-fd06-47eb-9476-d657de035975___38b5f7f20298384b7e31929c4e9dcbd6.svg"/>
            </div>
            <div class="w-8 m-1" title="Carrefour">
             <img alt="Carrefour" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/a444b850-b85d-41e6-b818-d96f1ef86263___cb60ea39faca05abdaa6b8e5af14f62b.svg"/>
            </div>
            <div class="w-8 m-1" title="Diners">
             <img alt="Diners" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/e05d36b6-afe0-4f26-8f49-8c20b21ddeb0___463bd9188dfae0d80cbc0e3e4f031307.svg"/>
            </div>
            <div class="w-8 m-1" title="American Express">
             <img alt="American Express" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/07be0868-4274-4aff-8b0c-d02307d06922___1dac6be5a7a3ede888213bef499134da.svg"/>
            </div>
            <div class="w-8 m-1" title="Boleto">
             <img alt="Boleto" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/6e58820f-503f-4158-ad1a-5d269da08123___d40bda99242e6a7c446b4afdaa1f89a5.svg"/>
            </div>
            <div class="w-8 m-1" title="Vale Troca">
             <img alt="Vale Troca" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/234a6af6-1e5f-4c2d-860d-41436b2b7991___8b2506c84078e9dd3e8f6e40d5d5c2d6.svg"/>
            </div>
            <div class="w-8 m-1" title="Cupom de Desconto">
             <img alt="Cupom de Desconto" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/c0014193-b52e-4262-b5db-aa380181cd11___18b7220f390f28433864d265c11f228f.svg"/>
            </div>
            <div class="w-8 m-1" title="Pix">
             <img alt="Pix" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/4b9f10b4-f6fc-4dc9-9f2f-17cc6e4e18d4___350228ac9a4051372b32a5418cb8a397.svg"/>
            </div>
           </div>
          </div>
          <div class="max-w-[50%] lg:max-w-fit">
           <span class="text-xs">
            Débito Bancário
           </span>
           <div class="flex flex-wrap">
            <div class="w-8 m-1" title="Itaú">
             <img alt="Itaú" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/abcc8540-6fd8-478f-aa12-cf1486a792ee___cbb2ca5b5a196cbb5daca8af9566b174.svg"/>
            </div>
            <div class="w-8 m-1" title="Bradesco">
             <img alt="Bradesco" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/3b98fc3b-c0a3-4aa9-b0f3-d4b07f6b549e___51f5a104af84c83846b485a773b8afb5.svg"/>
            </div>
            <div class="w-8 m-1" title="Santander">
             <img alt="Santander" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/5dc7d383-5992-4bba-b7e6-c43f45bb5f2e___f0b471f699e56d092a66d6ba65efab6d.svg"/>
            </div>
            <div class="w-8 m-1" title="Nubank">
             <img alt="Nubank" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/d4722670-205b-40a3-8f0d-b9d15bbd7cba___f90be9d03e6fc272b52bd1d8e2e8038b.svg"/>
            </div>
            <div class="w-8 m-1" title="Original">
             <img alt="Original" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/8840924e-033e-4434-ac4e-5f43b34e73f6___50bf4a9f02fa8fc8763ca9e774146a01.svg"/>
            </div>
            <div class="w-8 m-1" title="C6 Bank">
             <img alt="C6 Bank" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ccd0d1c4-a1d4-48b6-9c1a-7942d288a5cd___71ed28bb1da71664d599d47a2011aece.svg"/>
            </div>
            <div class="w-8 m-1" title="Banco Inter">
             <img alt="Banco Inter" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ce605433-d389-4822-9bc3-f5d1233671b1___4b387b9489585955a74e106290f5318d.svg"/>
            </div>
           </div>
          </div>
         </div>
        </div>
       </div>
      </section>
     </div>
    </div>
    <div>
     <span class="text-base lg:font-bold text-center lg:text-left md:mb-5 -order-1">
      Tire suas dúvidas:
     </span>
     <div class="flex justify-around lg:block">
      <div class="mb-5">
       <p class="mb-1 text-xs text-center lg:text-left">
        Regiões metropolitanas:
       </p>
       <div class="flex justify-center text-default-dark text-md border rounded-md border-default-dark px-4 md:px-10 py-3">
        <svg class="hidden lg:block" fill="none" height="24" width="24" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M8.435 5.147A.6.6 0 0 0 8.03 5H5.608a.61.61 0 0 0-.576.413.6.6 0 0 0-.03.241 14.9 14.9 0 0 0 2.313 6.513l.005.007a14.7 14.7 0 0 0 4.519 4.51l.008.005A14.94 14.94 0 0 0 18.343 19a.61.61 0 0 0 .606-.363.6.6 0 0 0 .05-.244v-2.438a.604.604 0 0 0-.52-.614 11.3 11.3 0 0 1-2.473-.616h-.002a.61.61 0 0 0-.642.135l-1.02 1.017a1 1 0 0 1-1.2.162 13.86 13.86 0 0 1-5.202-5.192 1 1 0 0 1 .163-1.203l1.02-1.017a.6.6 0 0 0 .134-.636v-.003a11.3 11.3 0 0 1-.618-2.47.6.6 0 0 0-.204-.37M8.017 3a2.61 2.61 0 0 1 2.603 2.24l.001.01c.092.696.263 1.379.508 2.036a2.6 2.6 0 0 1-.588 2.75l-.004.003-.463.463a11.9 11.9 0 0 0 3.412 3.403l.47-.468a2.61 2.61 0 0 1 2.749-.587c.659.246 1.344.416 2.041.508l.01.001A2.61 2.61 0 0 1 21 15.99v2.396a2.6 2.6 0 0 1-1.774 2.477c-.344.116-.709.159-1.07.126l-.018-.001a16.94 16.94 0 0 1-7.374-2.617 16.7 16.7 0 0 1-5.129-5.119 16.9 16.9 0 0 1-2.623-7.396l-.001-.015a2.6 2.6 0 0 1 1.544-2.619C4.887 3.076 5.245 3 5.606 3z" fill="#1E5BC6" fill-rule="evenodd">
         </path>
        </svg>
        <a class="mx-2 whitespace-nowrap" href="tel:1130042222">
         11 3004-2222
        </a>
       </div>
      </div>
      <div class="mb-5">
       <p class="mb-1 text-xs text-center lg:text-left">
        Demais regiões:
       </p>
       <div class="flex justify-center text-default-dark text-md border rounded-md border-default-dark px-4 md:px-10 py-3">
        <svg class="hidden lg:block" fill="none" height="24" width="24" xmlns="http://www.w3.org/2000/svg">
         <path clip-rule="evenodd" d="M8.435 5.147A.6.6 0 0 0 8.03 5H5.608a.61.61 0 0 0-.576.413.6.6 0 0 0-.03.241 14.9 14.9 0 0 0 2.313 6.513l.005.007a14.7 14.7 0 0 0 4.519 4.51l.008.005A14.94 14.94 0 0 0 18.343 19a.61.61 0 0 0 .606-.363.6.6 0 0 0 .05-.244v-2.438a.604.604 0 0 0-.52-.614 11.3 11.3 0 0 1-2.473-.616h-.002a.61.61 0 0 0-.642.135l-1.02 1.017a1 1 0 0 1-1.2.162 13.86 13.86 0 0 1-5.202-5.192 1 1 0 0 1 .163-1.203l1.02-1.017a.6.6 0 0 0 .134-.636v-.003a11.3 11.3 0 0 1-.618-2.47.6.6 0 0 0-.204-.37M8.017 3a2.61 2.61 0 0 1 2.603 2.24l.001.01c.092.696.263 1.379.508 2.036a2.6 2.6 0 0 1-.588 2.75l-.004.003-.463.463a11.9 11.9 0 0 0 3.412 3.403l.47-.468a2.61 2.61 0 0 1 2.749-.587c.659.246 1.344.416 2.041.508l.01.001A2.61 2.61 0 0 1 21 15.99v2.396a2.6 2.6 0 0 1-1.774 2.477c-.344.116-.709.159-1.07.126l-.018-.001a16.94 16.94 0 0 1-7.374-2.617 16.7 16.7 0 0 1-5.129-5.119 16.9 16.9 0 0 1-2.623-7.396l-.001-.015a2.6 2.6 0 0 1 1.544-2.619C4.887 3.076 5.245 3 5.606 3z" fill="#1E5BC6" fill-rule="evenodd">
         </path>
        </svg>
        <a class="mx-2 whitespace-nowrap" href="tel:08007182222">
         0800-718-2222
        </a>
       </div>
      </div>
     </div>
     <div class="mt-4 text-center lg:text-left">
      <p class="text-sm">
       Horário de atendimento:
      </p>
      <p class="text-sm font-semibold">
       De segunda a domingo, das 08 às 21h.
      </p>
      <p class="text-xs text-text-light">
       *Horário de Brasília
      </p>
     </div>
    </div>
    <div class="flex justify-between grow md:order-1 w-full">
     <div class="hidden md:block">
      <span class="text-base lg:font-bold text-center">
       Formas de Pagamento
      </span>
      <div class="lg:block flex mt-5">
       <div class="max-w-[50%] lg:max-w-fit">
        <span class="text-xs">
         Crédito
        </span>
        <div class="flex flex-wrap items-center">
         <div class="w-8 m-1" title="Mastercard">
          <img alt="Mastercard" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/1bd6e0e1-589a-464c-ae5a-6d7338ba8a11___172a42e72a11a69986c163db638da364.svg"/>
         </div>
         <div class="w-8 m-1" title="Visa">
          <img alt="Visa" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/0590601c-3995-4177-965a-60af64e4527b___d75c2d1e21210c45879cb2c0a7ad4490.svg"/>
         </div>
         <div class="w-8 m-1" title="Elo">
          <img alt="Elo" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ea1a6930-fd06-47eb-9476-d657de035975___38b5f7f20298384b7e31929c4e9dcbd6.svg"/>
         </div>
         <div class="w-8 m-1" title="Carrefour">
          <img alt="Carrefour" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/a444b850-b85d-41e6-b818-d96f1ef86263___cb60ea39faca05abdaa6b8e5af14f62b.svg"/>
         </div>
         <div class="w-8 m-1" title="Diners">
          <img alt="Diners" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/e05d36b6-afe0-4f26-8f49-8c20b21ddeb0___463bd9188dfae0d80cbc0e3e4f031307.svg"/>
         </div>
         <div class="w-8 m-1" title="American Express">
          <img alt="American Express" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/07be0868-4274-4aff-8b0c-d02307d06922___1dac6be5a7a3ede888213bef499134da.svg"/>
         </div>
         <div class="w-8 m-1" title="Boleto">
          <img alt="Boleto" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/6e58820f-503f-4158-ad1a-5d269da08123___d40bda99242e6a7c446b4afdaa1f89a5.svg"/>
         </div>
         <div class="w-8 m-1" title="Vale Troca">
          <img alt="Vale Troca" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/234a6af6-1e5f-4c2d-860d-41436b2b7991___8b2506c84078e9dd3e8f6e40d5d5c2d6.svg"/>
         </div>
         <div class="w-8 m-1" title="Cupom de Desconto">
          <img alt="Cupom de Desconto" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/c0014193-b52e-4262-b5db-aa380181cd11___18b7220f390f28433864d265c11f228f.svg"/>
         </div>
         <div class="w-8 m-1" title="Pix">
          <img alt="Pix" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/4b9f10b4-f6fc-4dc9-9f2f-17cc6e4e18d4___350228ac9a4051372b32a5418cb8a397.svg"/>
         </div>
        </div>
       </div>
       <div class="max-w-[50%] lg:max-w-fit">
        <span class="text-xs">
         Débito Bancário
        </span>
        <div class="flex flex-wrap">
         <div class="w-8 m-1" title="Itaú">
          <img alt="Itaú" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/abcc8540-6fd8-478f-aa12-cf1486a792ee___cbb2ca5b5a196cbb5daca8af9566b174.svg"/>
         </div>
         <div class="w-8 m-1" title="Bradesco">
          <img alt="Bradesco" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/3b98fc3b-c0a3-4aa9-b0f3-d4b07f6b549e___51f5a104af84c83846b485a773b8afb5.svg"/>
         </div>
         <div class="w-8 m-1" title="Santander">
          <img alt="Santander" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/5dc7d383-5992-4bba-b7e6-c43f45bb5f2e___f0b471f699e56d092a66d6ba65efab6d.svg"/>
         </div>
         <div class="w-8 m-1" title="Nubank">
          <img alt="Nubank" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/d4722670-205b-40a3-8f0d-b9d15bbd7cba___f90be9d03e6fc272b52bd1d8e2e8038b.svg"/>
         </div>
         <div class="w-8 m-1" title="Original">
          <img alt="Original" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/8840924e-033e-4434-ac4e-5f43b34e73f6___50bf4a9f02fa8fc8763ca9e774146a01.svg"/>
         </div>
         <div class="w-8 m-1" title="C6 Bank">
          <img alt="C6 Bank" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ccd0d1c4-a1d4-48b6-9c1a-7942d288a5cd___71ed28bb1da71664d599d47a2011aece.svg"/>
         </div>
         <div class="w-8 m-1" title="Banco Inter">
          <img alt="Banco Inter" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ce605433-d389-4822-9bc3-f5d1233671b1___4b387b9489585955a74e106290f5318d.svg"/>
         </div>
        </div>
       </div>
      </div>
     </div>
     <div>
      <span class="hidden md:block text-base lg:font-bold text-center">
       Siga-nos nas redes sociais
      </span>
      <div class="mt-5">
       <div class="flex justify-center space-x-10 lg:mt-3">
        <a aria-label="Facebook" href="https://www.facebook.com/CarrefourBR">
         <img alt="Facebook" class="w-6 h-6" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/98a4a572-a233-4f80-8354-035dd874d0cb___05775e3aa2f571826034d77b0c481c93.svg"/>
        </a>
        <a aria-label="X" href="https://www.x.com/CarrefourBrasil">
         <img alt="X" class="w-6 h-6" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/8bc4d926-7ce4-4965-854f-cfb8ef248272___788eae49be27c6e1fcb26785a794756c.svg"/>
        </a>
        <a aria-label="Instagram" href="https://www.instagram.com/CarrefourBrasil">
         <img alt="Instagram" class="w-6 h-6" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/245f2eee-f986-4c83-9c02-9a78c3e59210___4f73dad68463ded6d440ef4bd1da80e1.svg"/>
        </a>
        <a aria-label="Youtube" href="https://www.youtube.com/user/CarrefourBrasil">
         <img alt="Youtube" class="w-6 h-6" src="https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/56b7fa7d-e988-44b4-ae7a-cf0feac77dc1___c626cf071a1c767907025694423c1f51.svg"/>
        </a>
       </div>
      </div>
     </div>
    </div>
   </div>
   <div class="max-w-default mx-auto flex flex-col-reverse lg:flex-row justify-center">
    <div class="mt-8 text-center text-xs">
     <p class="mb-3">
      Carrefour Comércio e Indústria Ltda: Via de Acesso Norte, Km 38, nº 420, Empresarial Gato Preto, Cajamar - SP CEP 07799-100 | CNPJ: 45.543.915/0846-95
     </p>
     <p class="mb-3">
      Envio de documentos administrativos e jurídicos: Avenida Tucunaré, nº 125 - Tamboré, Barueri, SP | CEP 06460-020
     </p>
     <p class="mb-3">
      atendimento@carrefour.com.br |
      <a class="text-blue-600 underline" href="https://www.carrefour.com.br/mapa-do-site" rel="noopener noreferrer">
       Mapa do Site
      </a>
     </p>
     <p class="mb-3">
      https://www.carrefour.com.br/mapa-do-site
     </p>
    </div>
    <div class="mt-6 flex space-x-10 justify-center lg:mx-10">
     <div class="w-20 self-center">
      <img alt="Ambiente Seguro" class="object-contain" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAXgAAACECAMAAACtZMBCAAAAIVBMVEVHcEwzMzMzMzMyMjIzMzMyMjIyMjIyMjIyMjIzMzMzMzP3oeR4AAAACnRSTlMAwUHkoYNkIBAwCtBDVAAAAAlwSFlzAAAsSwAALEsBpT2WqQAACaJJREFUeNrtne1isyoMgEsCAbz/Cz7vqiIfAVHRbj3Jr61V0ccQQgjp6yUiIiIiIiIiIiIiIiIiIiIiIiIiIiIiIiIiIiIiIvI/E+sBwAqHJ8WBUTjNogwIkIdU3azQF0Etiv+AtuuJEUF/txBOrCAJm8fVfVF6J3xus+6xuiMqpZIPxNzcz13RQtmSFvJ325nA3SRWxQb0KNbmDln5KlvtCnpQU5W5mfv3MXSd4TyQMVprYwh8fvDPZXz8Ty5uuyjT8cNdQE1sOC4Tf8afWdWd+9IsX47xbeD9fiufs03Y9BuVTzRSfrGOWM5RsNtlNK+A1VM3DJwjckIzV602/NdmpLGZuQH/7tkmVHprpc+LcBJ8+cAPg9dN7oH8CGOzPJCqtGFqvVE3wCenHQJfdLFnwS+N4J6aTnbcYGL5LxiVRwY8Ev1YVTKqMIMF+B/POBaXPBLUwG8nvG9g+xfCcdmF6SwMu/tqzCiFZy6lKp9T3kUw+c+a7IUV4E1TlzI3OYDPj6z1jEuC+z3FDLLy+q2C3KVUZSDBvDtiZqk8Jip/EHzW4KPgocOOuKkyJp54xwQcD+S7wupvTVXws1Los+BThXsUvOkZGtQQW0PzG1bMiPLWvlLlcfl404sCvE1M0RHwWLg2j4JXPV46VZyR4wqvl4tB2aUAc1DzkW3wr/Pg5wk7fAh8l8di9xyfbqNmlwBFCs//fOVNrvLzm0roFOf606YG5xlMNMA+Cb4TKQ5wKPXKzBQqP78Tl6n8Ypow7pEFeDo9uOJysvoIeOgzIjN4f/kVU2jTFHcxv5FI5RfT1ARv0yHgIPhZB8wvBq+uuzV661mFR0nzk6Qqvyj8+2hTAf8eFyK6R8HPDwZfDR43JpSP5yZSwPBG1kCWjo34G/wcDyTSxRykAK8pFluAT8z8IfDJheH3gqfIVhXDq1n+d5FZgbXFAjwXPumL1VABPomXHgKfRup+L3gVN2MYP07Fb6DyGQdewyXw873Q14JPw+r58BrC4zY0s/21Az7JQDkBfn42/63gTeqOZrPUbV0idIxtLKb4wd4nmkXUGuLxVfDKxOI58DbczCHwyYXp14LPrLpJjfPmzayW3W7WvgAfXcfO2UBhEnTYqwnDj/lOryZf2nNlsNckyh/Rpvgxy1iNii91CnzwKb8QfOGAlfMes93Qv36fuze2GquZp1DuCni3GJvvA19ZSjMxeIqaMhSNATvgZwxwBfw62H8feKqkZXIuz5t5NNuaw2BQBx9Px06CX/zbB8CHzJAl4As7sgSPzyaRqMrSMUSIIO73sZLbB8DPxuZu8EUa/HE5ljjPOHZGR4wg6U55VkPSHxjw5rqpCQtxt4Kny9iPrkcZxk65yJVPwbssBu12wGMUjDgNPiRu3QfeTIOknzxyczu98UzBz3eo0jiAqYKneLQ4Dz5YuLvA0zRMesdadnk7jk5ROq3Nnf4meEqU4Dz4YGzuAo/jwPcGKDS/erX53xn4F/xz9LMDefCO1HR95pp6ADeBX95rnmB1UA6pPLPGulkUE/5yPZH82Wop/ZaweaIRq6nEyTjwSw7pqSDZvhqaIRsNlns0/caNKjqA4aZe3eCLR/avEeAXNjeB78rm6B0p+vI9VG2dPGRX7ICPQ/lMtnC8meISeBbyWPCXc8KgH7ytHmlaUcEKeJNuzso3QV8DD18Ffry8t/z/7M74S/uDvgH8nxQBL+AFvIAX8AJewD8PHkgrpckL+EfBg+qplyLgB4NPq6fU66UI+LHgbV4aywr4R8AXi9JKwD8B3nSv7wn4keBtCLQCrCvilV3FAn4keJMUCzItlRfwI8GrNJ9FNcLMAn4geJdtefXz/07A3wy+gNnYYyng7wR/5FiR8+B9btMF/KM23mfepdj4270aTGnqBlwBf4cfP+v/cD8ezLwTG5WmKAbk2YT8fEh3pNfyYCYuQ7km+ic2M7uE8zSXqtSaq1UZTqP1/u4onN8CvybMIgEYnFoFVY6DpzQOpCjtZ+2idpAFkUId3lCcsey56yUcTu1aldz9jS+c/6FYjVNVtPvgLbOhZK02uQ/e9pRmB3Ul//8y+NuikxbrSd674AEbBSTPgc+XGtjcdWWfA39XPF43Mt72wPMJ/ep1DXxRw4LrF/Yx8DetQFGL7A54aFQ8vQI+MiXVPTIja4jvrrluO6RUa2X2EHi1DYr/ZHZuoA983AeV/tm0ppIxvx88quznCFz5alGHBkbb+Y4sAz9nGbQzEY6Ad0XXBY0VTFUjheQ2z3I7uh88LSdjThXzAXsrmz/Bk+C7fPIj4KFZCb0JHnirZ/1Z8JFlUZkdjJqgPefi68GrveTzE+BdWjeX/WkCGq7ynwSvD4O307RTF/ME+PA2k5vLXBg1+JciPgLeTy2Vb4Gn3cc/A17H4DV/b/506aVfBH6btHMT8Rb4/e2FlzW+FhpRg23NR5JWFRdlyTAprtIU7qrdCfA2HjhdbRSlob+N8iHwvl42r7KBMvVD1UjwNjHfUPPYYbAr/5k0bWrEqBrg7f4IdwC8/ScQBSGh6XHZwaOrfn6fKzcrR9sDnnWHYN7Wra+GDNSORRkM/gM7u7NIRN6FO8Ab7h1eBL8g2AU/agq1Psu1WgZ4fMR3OXraB+85rRsDflW9Kng32pH/QPWOoPWae3Rkylrohp0dAj5sw6+C96PBwzjwx0cKR2Xor+HHO+4NjwDvC763ezUfqdCUPJDKOkxrAoVTmWJyFjwiYrnMUvVY9fD45CDy539R2qQBmBZ4bj7Pgp/6/HgqOysWnaD9+SWfRF839OaCX5TOxntiNaoKnsoZv0t7pOV+pW9z6wxvy2l0rGY1bXBJrnmj6YDWFZ2EPfCmOtlPwIewkSrGPM+Gl/Tri4S6NX6Lx9sKeFsujyJTTTQt+FeUki/mNno3Hv03xPhzpmbjhMCDL3+sznD1czfSxa/8UTmb3pb8/7jCw09UcmXvdbravILnc/hUEVvLwIehWvvUadI8eFu8qbiJn1uCqBDtH1d4Hc2WMc9sqQz0OuO0XgCziqhRhh4qxCLjqYhOFqt6SROIN2aTPS7Ymn+1wdcnfDvesXlVwL+K8bVaA/Wvj6zQfKod8FUs3DILlyhWgIfCVao0odzrKyxN5an2wC+/lVsHzyTExszqS3+q3cRftzN8+W6zF7WLurk1TfBMtN8wcwEqF8So0YSC1xcIpHNljOe92GFfbZZdj4ZcdS6eVADlwOcpTWUTfAr93xQHtG7KsFfON0Ses73h6/PBFQuXLyEiIiIiIiIiIiIiIiIiIiJSyH/U3jSR3CNJ4wAAAABJRU5ErkJggg=="/>
     </div>
     <div class="w-20">
      <a href="https://www.ebit.com.br/10581/selo" title="Ebit - Avaliado pelos cosumidores">
       <img alt="Ebit - Avaliado pelos cosumidores" class="object-contain" src="https://statics.cloud.carrefour.com.br/nav/assets/ebit-CtGrR4L0.png"/>
      </a>
     </div>
    </div>
   </div>
  </footer>
  <script>
   ((u,f)=>{if(!window.history.state||!window.history.state.key){let h=Math.random().toString(32).slice(2);window.history.replaceState({key:h},"")}try{let p=JSON.parse(sessionStorage.getItem(u)||"{}")[f||window.history.state.key];typeof p=="number"&&window.scrollTo(0,p)}catch(h){console.error(h),sessionStorage.removeItem(u)}})("react-router-scroll-positions", null)
  </script>
  <!--$-->
  <script>
   window.__reactRouterContext.streamController.enqueue("[{\"_1\":2,\"_2396\":-5,\"_2397\":-5},\"loaderData\",{\"_3\":4,\"_20\":21,\"_2314\":2315},\"root\",{\"_5\":6,\"_7\":8,\"_9\":10,\"_11\":12,\"_13\":14,\"_15\":16,\"_19\":18},\"appTheme\",\"nfood\",\"domain\",\"www.carrefour.com.br\",\"cookies\",{},\"pageViewID\",\"09f74f92-78ec-4af8-b844-379ed5d84266\",\"cartQuantity\",0,\"cartInfo\",{\"_17\":18},\"cartId\",\"\",\"deliveryDisplayName\",\"layout/default\",{\"_22\":23,\"_301\":302,\"_515\":516},\"data\",{\"_24\":25},\"page\",{\"_26\":27,\"_28\":29,\"_293\":294},\"id\",\"8feae76d-a3ae-4b3d-8d14-38f102179027\",\"sections\",[30,43,54,105,124,129,133,152,158,228,251,280,285],{\"_22\":31,\"_26\":40,\"_41\":42},{\"_32\":33,\"_34\":35,\"_36\":37,\"_38\":39},\"mobileImage\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/b191bf26-c33f-4e23-80ad-be9fed9e5a81___d80e1d533d47c5ca3e7c59a6b228d732.png\",\"alt\",\"resgate\",\"href\",\"/meucarrefour#crfimt=hm-tlink|carrefour-shopping|header-topo|campanha|cashback-resgate|15|311224\",\"desktopImage\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ce2816be-a715-4ae9-af18-6e1db6975e92___803f43c483b1f56b25413aeb2da0f6da.png\",\"1727380431167\",\"name\",\"BannerHeader\",{\"_22\":44,\"_26\":52,\"_41\":53},{\"_45\":46,\"_47\":46,\"_48\":49,\"_50\":51},\"hideDesktop\",false,\"hideMobile\",\"title\",\"primeiro banner\",\"contentId\",\"firstUnlimitailBanner\",\"1727978926592\",\"Unlimitail\",{\"_22\":55,\"_26\":103,\"_41\":104},{\"_56\":57},\"allItems\",[58,62,66,70,74,78,82,86,90,94,98],{\"_32\":59,\"_38\":60,\"_36\":61},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/7936bb32-3ba4-4bdc-87fa-51a5b1ababfc___9e2a4853b4b57041d5bd65d253d2cbe5.png\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/2bb480e3-d7a2-4b99-9a12-25e957f46aa8___92cb7b6899e4f3beaef14279a1a8603e.png\",\"/colecao/10671?map=productClusterIds\u0026order=#crfimt=home|shop|rotativo|sinal-verde_Linha branca _4p_05-09-a-07-09|1\",{\"_32\":63,\"_38\":64,\"_36\":65},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/beb272a1-d32c-4d57-91f1-0fde9cb35cbe___0cdef98e58910ef31227ce3baf5cafe3.png\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/0c45fddb-f4f7-4e18-98e3-787fd1930e3c___a2de7f83691a40e9ff1aff236dd1e1c2.png\",\"/colecao/28228?map=productClusterIds\u0026order=OrderByTopSaleDESC#crfimt=home|shop|rotativo|sinal-verde_Informática_4p_05-09-a-07-09|2\",{\"_32\":67,\"_38\":68,\"_36\":69},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/a834ae2f-6af1-41ec-949d-56795764b0f9___57b6a1c9a6aacd190d76b8e2cb7db065.png\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/298616e5-0a37-4868-97b0-118e2c1b7e6e___f6efb3a1b7ccf26d64219266fc2fcc5a.png\",\"/colecao/26477?map=productClusterIds\u0026order=OrderByTopSaleDESC#crfimt=home|shop|rotativo|sinal-verde_moveis_4p_05-09-a-07-09|3\",{\"_32\":71,\"_38\":72,\"_36\":73},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/3de9a77e-e3a0-4090-a093-5795a4cfa9ed___09406f502752569352be48e88f6e4df1.png\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/dfac710f-2826-40d3-bca4-64d265870fb0___99e4f801baf55aac2f5abb3ebee6f167.png\",\"/colecao/28260?map=productClusterIds#crfimt=home|shop|rotativo|esquenta-aniversario_geral_1p_29-08-a-04-09|1\",{\"_36\":75,\"_32\":76,\"_38\":77},\"/colecao/15161?map=productClusterIds#crfimt=home|shop|rotativo|esquenta-aniversario_PGC_1p_29-08-a-04-09|4\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/4e0fb360-539e-4008-ad13-9ee8496954b7___49c2c8ff99072a4ec204b3998f1c7998.png\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/1960c1e1-fcf8-4bea-b2ef-798cd9529a4e___df56f11bf6d9ee6690546999f9ffdab3.png\",{\"_32\":79,\"_38\":80,\"_36\":81},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/02904f8d-d299-4329-b883-adc289989ceb___e4e2b1850978fc91fee8ff24f71fcf6c.png\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/4ad0747f-1804-4afa-89e7-739cd81365eb___61040cbac845614c239484ddc0e7e408.png\",\"/colecao/27953?map=productClusterIds#crfimt=home|shop|rotativo|dia-do-gamer_games_1p_29-08-a-31-08|5\",{\"_32\":83,\"_36\":84,\"_38\":85},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/b5e1c313-4c4a-4954-9754-f4e38430d4c3___22c71f793e8f390fb17e33be02f4bba2.png\",\"/colecao/27039?map=productClusterIds#crfimt=home|shop|rotativo|institucional_Portáteis_1p_22-08-a-10-09|7\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/9f7059d7-4ddc-4b40-a6df-cbe2b951eaa4___95ab1083397b9b4ef6292452c981067b.png\",{\"_32\":87,\"_38\":88,\"_36\":89},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/502e04e3-2bd9-4eb8-9b11-aa78741dde8c___c2abd1a309ac306d98fc75760eaf98ea.png\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/a016dfc2-21d5-4ee4-81a9-f7d638f19970___3953b48b98cd9ce11f10a500a1b54c06.png\",\"/colecao/28028/score-desc/0?map=productClusterIds#crfimt=home|shop|rotativo|Volta-as-aulas_bazar+info_1p_21-07-a-31-07|9\",{\"_32\":91,\"_36\":92,\"_38\":93},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/38200c98-ecea-4ffb-8b0f-787a31b7730d___89bb48d5d8010f1ef33dd44bce3fd400.png\",\"/colecao/21732?map=productClusterIds#crfimt=home|shop|rotativo|institucional_Fitness_1p_22-08-a-10-09|8\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/177bb017-8646-4099-8f8b-91d0e5ac986d___2966d2e525c17aa720d57725c1f7f283.png\",{\"_32\":95,\"_38\":96,\"_36\":97},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/05dc7daf-345c-4c8b-913e-58bd72942b8c___d7e32725246a9739e91c91e551d9ae66.png\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/40970a73-a9a3-4831-a2ea-48c3a8e0a5f4___a64395aa2d4d78d3029a13383c7b63e6.png\",\"https://www.carrefour.com.br/cupons#crfimt=home|shop|rotativo|banner-pagina-de-cupons_15-08|7\",{\"_38\":99,\"_32\":100,\"_36\":101,\"_34\":102},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/9b639b03-6894-46c9-b900-7540152ca507___4ab68ac9a0a620fe048fcb53f3bb1f8c.jpg\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/5eecab3e-bbaa-4565-8b50-5ebb586f8814___d4904e8019c744d9623b1dd20143c7f1.jpg\",\"https://aquisicao.carrefoursolucoes.com.br/?utm_source=ecommerce\u0026utm_medium=banner\u0026utm_campaign=banner_aquisicao_shop\u0026utm_term=banner_shop\u0026utm_content=cartao_crf#crfimt\",\"Cartão Carrefour\",\"1727190116505\",\"Carousel\",{\"_22\":106,\"_26\":122,\"_41\":123},{\"_107\":108},\"banners\",[109,113,116,119],{\"_36\":110,\"_111\":112},\"/colecao/18341?map=productClusterIds\u0026order=#crfimt=home|shop|thumb|sinal-verde_Pneus_4p_05-09-a-07-09|1\",\"src\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/1410cc29-027d-482c-9cb3-6feba5a84379___7e01d429128b74e3acd0c866cdfbc0cf.png\",{\"_36\":114,\"_111\":115},\"/colecao/16589?map=productClusterIds\u0026order=OrderByPriceASC#crfimt=home|shop|thumb|sinal-verde_Telefonia_4p_05-09-a-07-09|2\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/4c95e4ae-afdc-4250-b05f-81d3090d1085___1d01e603c98ef4bfdbb0c5be5a9745e6.png\",{\"_36\":117,\"_111\":118},\"/colecao/7335?map=productClusterIds\u0026order=OrderByPriceASC#crfimt=home|shop|thumb|sinal-verde_Tvs_4p_05-09-a-07-09|3\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/9df324fc-97b1-456e-a258-08e534849163___d599ae324b03ad1a3d0b6ded2fc6d413.png\",{\"_36\":120,\"_111\":121},\"/colecao/22497?map=productClusterIds\u0026order=OrderByTopSaleDESC#crfimt=home|shop|thumb|sinal-verde_Climatização_4p_05-09-a-07-09|4\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/3d258543-96ef-48e3-928c-9bab09fddcb0___c0c58a75fcc9c6703375fef9f9a5f3c5.png\",\"1727380500722\",\"BannerList\",{\"_22\":125,\"_26\":128,\"_41\":53},{\"_45\":46,\"_47\":46,\"_48\":126,\"_50\":127},\"segundo banner\",\"secondUnlimitailBanner\",\"1727978990221\",{\"_22\":130,\"_26\":132,\"_41\":53},{\"_45\":46,\"_47\":46,\"_48\":131,\"_50\":131},\"patrocinados\",\"1727979018250\",{\"_22\":134,\"_26\":150,\"_41\":151},{\"_135\":136,\"_147\":148,\"_48\":149},\"searchParams\",{\"_137\":138,\"_139\":140,\"_141\":142,\"_143\":144,\"_145\":146},\"maxNumberProducts\",12,\"after\",\"0\",\"hideUnavailableItems\",true,\"orderBy\",\"orders_desc\",\"collection\",\"15129\",\"showMore\",\"https://www.carrefour.com.br/colecao/15129?map=productClusterIds#crfimt=home|shop|vitrine-2|ofertas_da_semana_0904|1\",\"Ofertas da semana\",\"1727706168204\",\"DynamicShelf\",{\"_22\":153,\"_26\":156,\"_41\":157},{\"_36\":154,\"_111\":155},\"/colecao/27953?map=productClusterIds\u0026order=OrderByTopSaleDESC#crfimt=home|shop|timer|sinal-verde_Games + Acessórios _4p_05-09-a-07-09|\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/70dca319-f5b8-4581-8896-b9fbc7a63acb___af118c5d1676e2fb2b92c4e92dd0d699.png\",\"1727380756026\",\"BannerMiddle\",{\"_22\":159,\"_26\":226,\"_41\":227},{\"_160\":161,\"_48\":225},\"category\",[162,166,170,174,177,181,185,189,193,197,201,205,209,213,217,221],{\"_111\":163,\"_48\":164,\"_36\":165},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/d7da8e92-174f-4983-8d94-aa339d5f331d___92e7a9952b0833d1af8336b3cf6d892a.png\",\"Cupons\",\"https://www.carrefour.com.br/cupons#crfimt=home|shop|galeria|esporte_260525|1\",{\"_111\":167,\"_48\":168,\"_36\":169},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/e9c74790-857b-44a7-888b-02d72630baaa___dd6bacf116701b7eb633ae7f98f8a729.png\",\"Retire na Loja\",\"/retire-na-loja#crfimt=ho
   // me|shop|galeria|retire_na_loja_260525|2\",{\"_111\":171,\"_48\":172,\"_36\":173},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/10dae474-b778-4ca2-a280-280938c40be6___34a4e220c19873d6172c245e2b588178.png\",\"Frete Grátis\",\"/colecao/17812/?map=productClusterIds#crfimt=home|shop|galeria|frete_gratis_281123|3\",{\"_111\":175,\"_48\":102,\"_36\":176},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/12b582e5-8450-4bfa-9849-a73c156a9052___c52dbb295a8f99a155fd35b4a23c880f.png\",\" https://www.carrefoursolucoes.com.br/faca-seu-cartao-carrefour?utm_source=ecomm\u0026utm_medium=banner\u0026utm_campaign=crf_conversao_ecom\u0026utm_term=mar-aberto\u0026utm_content=banner1\",{\"_111\":178,\"_48\":179,\"_36\":180},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/9c94378b-5b35-4f53-9eea-ae34acfcb441___aac3ceef60b53b684dc46f2692b12e8a.png\",\"Gift Card\",\"/wl/giftcard#crfimt=home|shop|galeria|giftcard_280525|\",{\"_111\":182,\"_48\":183,\"_36\":184},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/64ef38af-cba9-4d81-a9e9-ab4c67ec6d82___bc56eef282a632c78ad4532ce00f98ee.png\",\"Mercado\",\"mercado.php",{\"_111\":186,\"_48\":187,\"_36\":188},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/9c658b21-afa6-4e6e-b54f-4fae675c758d___53c31159e337713e5b940494995baa6e.png\",\"Drogarias\",\"mercado.php",{\"_111\":190,\"_48\":191,\"_36\":192},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/d226913a-6e1e-480c-b711-2ba37fd839cc___a7e05bd13534b371e37a6e60d9311d38.png\",\"Compras Internacionais\",\"/importados#crfimt=home|shop|galeria|importados_260525|4\",{\"_111\":194,\"_48\":195,\"_36\":196},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/e9b6d671-c3c6-4672-bd08-e129b31575b8___1e9e1764534b54a3be237cc9778b5486.png\",\"Utilidades\",\"https://www.carrefour.com.br/utilidades-domesticas/?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|ud_260525|7\",{\"_111\":198,\"_48\":199,\"_36\":200},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/79688f03-2ef6-468c-93bd-63576b35b7b6___171f8858392b4b26f635914fa72516b7.png\",\"Eletroportáteis\",\"https://www.carrefour.com.br/eletroportateis/?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|eletroportateis_281123|8\",{\"_111\":202,\"_48\":203,\"_36\":204},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/6c36530d-5795-4f2f-b82b-357501e1ff18___b79447b7323f47cd9b71403288b69826.png\",\"Games\",\"/wl/mundo-gamer#crfimt=home|shop|galeria|mercado_260525|10\",{\"_111\":206,\"_48\":207,\"_36\":208},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/11140aa4-8a9d-4441-94d1-461ea0233bba___dce4824af06c7cb77dee366ae82e6cf0.png\",\"Eletrodomésticos\",\"https://www.carrefour.com.br/eletrodomesticos?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|eletrodomesticos_260525|11\",{\"_111\":210,\"_48\":211,\"_36\":212},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/107143fc-6a0e-48bc-aa91-a0ec6a454a44___c64a406ff576439918d2b5e9c655bb2d.png\",\"Cama, Mesa e Banho\",\"https://www.carrefour.com.br/cama-mesa-e-banho/?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|cameba_260525|12\",{\"_111\":214,\"_48\":215,\"_36\":216},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/08730557-c4ff-40f3-b55a-6401f35d6ba4___df5d077368db315a691c4032eb969b01.png\",\"Bebês\",\"https://www.carrefour.com.br/mundo-bebe#crfimt=home|shop|galeria|mundo_bebe_260525|13\",{\"_111\":218,\"_36\":219,\"_48\":220},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/b1398e72-153c-4c73-807b-5be3aba09e73___4e2279080e069b4b4cf01e2b55165f32.png\",\"https://www.carrefour.com.br/informatica/?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|informatica_260525|15\",\"Informática\",{\"_111\":222,\"_48\":223,\"_36\":224},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/223bc497-5f1f-42a2-8152-b078142ff0d9___6c058552a6b419b99b01be186a1a28c9.png\",\"Áudio\",\"https://www.carrefour.com.br/audio?order=OrderByTopSaleDESC#crfimt=home|shop|galeria|audio_4p_260525|6\",\"Mercado e Shopping\",\"1727360339180\",\"Categories\",{\"_22\":229,\"_26\":249,\"_41\":250},{\"_107\":230},[231,234,237,240,243,246],{\"_36\":232,\"_111\":233},\"/colecao/27953?map=productClusterIds#crfimt=home|shop|mosaico|institucional_Games_1p_22-08-a-11-09|1\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/168260ef-2224-422e-999f-b3124c1546e5___36b2e0fb627b00ea15b96c13ba840625.png\",{\"_111\":235,\"_36\":236},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/eb7b3e71-f79d-4836-9ec2-6cd1d6aaaf46___f0c6b168dd2a99cdb1007fde43feea64.png\",\"/colecao/15161?map=productClusterIds#crfimt=home|shop|mosaico|institucional_PGC_1p_22-08-a-11-09|2\",{\"_111\":238,\"_36\":239},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/203c6a66-cf5d-40e8-9b55-7939735b2027___89c988a1080c7e8bd203e509c1cea4bf.png\",\"/colecao/26749?map=productClusterIds#crfimt=home|shop|mosaico|institucional__1p_22-08-a-11-09|3\",{\"_111\":241,\"_36\":242},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/10d3385c-7c33-4f31-8862-54ac9c28b34e___55bf25fad6ff3549d2baf0bca39da5f0.png\",\"/colecao/28181?map=productClusterIds#crfimt=home|shop|mosaico|institucional_Clima (leveros)_1p_22-08-a-11-09|4\",{\"_111\":244,\"_36\":245},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/c6f2744b-6f1c-4330-98d0-d47d2a8baf48___d15b207bf0d1ddbae707753ffd3b4759.png\",\"/colecao/6232?map=productClusterIds#crfimt=home|shop|mosaico|institucional_Audio_1p_22-08-a-11-09|5\",{\"_111\":247,\"_36\":248},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/996c9906-bf12-4f6d-9ef7-c5b9ae8c8842___4a5ea9a9ef19f4462fec46c1841a8597.png\",\"/colecao/28205?map=productClusterIds#crfimt=home|shop|mosaico|institucional_linha branca_1p_22-08-a-11-09|6\",\"1727453391445\",\"PartnersBanners\",{\"_22\":252,\"_26\":278,\"_41\":279},{\"_253\":254,\"_277\":257},\"aisles\",[255,262,267,272],{\"_135\":256,\"_48\":260,\"_147\":261},{\"_137\":257,\"_139\":140,\"_141\":142,\"_143\":258,\"_145\":259},4,\"score_desc\",\"1560\",\"TV \u0026 Vídeo\",\"https://www.carrefour.com.br/colecao/1560?map=productClusterIds#crfimt=home|shop|vitrine-1|tvs_062025|1\",{\"_135\":263,\"_48\":265,\"_147\":266},{\"_137\":257,\"_139\":140,\"_141\":142,\"_143\":258,\"_145\":264},\"15123\",\"Móveis\",\"https://www.carrefour.com.br/colecao/15123?map=productClusterIds#crfimt=home|shop|vitrine-2|moveis_062025|2\",{\"_135\":268,\"_48\":270,\"_147\":271},{\"_137\":257,\"_139\":140,\"_141\":142,\"_143\":258,\"_145\":269},\"16204\",\"Pneus\",\"https://www.carrefour.com.br/colecao/16204?map=productClusterIds#crfimt=home|shop|vitrine-3|pneus_062025|3\",{\"_135\":273,\"_48\":275,\"_147\":276},{\"_137\":257,\"_139\":140,\"_141\":142,\"_143\":144,\"_145\":274},\"15124\",\"Smartphone\",\"https://www.carrefour.com.br/colecao/15124?map=productClusterIds#crfimt=home|shop|vitrine-4|Smartphones_062025|4\",\"limit\",\"1727791010065\",\"ShelfList\",{\"_22\":281,\"_26\":284,\"_41\":53},{\"_45\":46,\"_47\":46,\"_48\":282,\"_50\":283},\"terceiro banner\",\"thirdUnlimitailBanner\",\"1727979044061\",{\"_22\":286,\"_26\":291,\"_41\":292},{\"_287\":288,\"_289\":290},\"button\",\"Regras das promoções Carrefour\",\"content\",\"{\\\"blocks\\\":[{\\\"key\\\":\\\"cabr4\\\",\\\"text\\\":\\\"Regras e condições das promoções Carrefour\\\",\\\"type\\\":\\\"header-one\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"1b8v2\\\",\\\"text\\\":\\\"\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"6om9b\\\",\\\"text\\\":\\\"Regras para utilização de Gift Cards \\\\nAo comprar o seu Gift Card conosco, é necessário ler atentamente todos os Termos \u0026 Condições e demais informações disponíveis na descrição de cada Gift Card. Cada Gift Card tem um regulamento específico para sua utilização. Ao conferir as regras do Gift Card que deseja adquirir, você garante aproveitar o presente com tranquilidade e sem imprevistos.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":37,\\\"style\\\":\\\"BOLD\\\"},{\\\"offset\\\":112,\\\"length\\\":18,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"1mf3q\\\",\\\"text\\\":\\\"\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"furc4\\\",\\\"text\\\":\\\"Regras para Retire na loja\\\\nA modalidade 'Retire na loja' é elegível para um grupo específico de produtos comercializados diretamente pelo site Carrefour.com, sinalizados pela opção de 'Retire na loja' no check out (finalização do pedido). Tal modalidade não está disponível para produtos ofertados e vendidos por parceiros comerciais (Marketplace) e, sujeita à disponibilidade de estoque. Verifique a disponibilidade pelo seu CEP.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":26,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"f2b9o\\\",\\\"text\\\":\\\"\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"3uobc\\\",\\\"text\\\":\\\"Regras para Comercialização de Bebidas Alcoólicas\\\\nA venda e o consumo de bebidas alcoólicas são proibidos para menores de 18 (dezoito) anos. Bebida Alcoólica pode causar dependência química, e em excesso, provoca graves males à saúde. Beba com Moderação.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":49,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"5n0bl\\\",\\\"text\\\":\\\"Regras para Seleção de produtos MadeiraMadeira com Frete Grátis\\\\n*Condição de Frete Grátis para Regiões Sul e Sudeste em Seleção de produtos da loja parceira MadeiraMadeira da lista www.carrefour.com.br/colecao/15461?map=productClusterIds, válido por tempo indeterminado ou enquanto durarem os nossos estoques. Condição elegível somente para produtos anunciados, vendidos e entregues pelo Carrefour.com, com entrega sob responsabilidade da Lojas Parceira MadeiraMadeira (Marketplace). Preços exclusivos do site.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":63,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[{\\\"offset\\\":181,\\\"length\\\":56,\\\"key\\\":0}],\\\"data\\\":{}},{\\\"key\\\":\\\"d0rfn\\\",\\\"text\\\":\\\"Regras para Seleção de produtos Olist com Frete Grátis\\\\n*Condição de Frete Grátis para todo o Brasil em Seleção de produtos da loja parceira Olist da lista www.carrefour.com.br/colecao/13532?map=productClusterIds, válido por tempo indeterminado ou enquanto durarem os nossos estoques. Condição elegível somente para produtos anunciados, vendidos e entregues pelo Carrefour.com, com entrega sob responsabilidade da Lojas Parceira Olist (Marketplace). Preços exclusivos do site.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":54,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[{\\\"offset\\\":155,\\\"length\\\":56,\\\"key\\\":1}],\\\"data\\\":{}},{\\\"key\\\":\\\"267jv\\\",\\\"text\\\":\\\"Regras para Seleção de produtos Samsung com Frete Grátis\\\\n*Condição de Frete Grátis para todo o Brasil em Seleção de produtos da loja parceira Samsung da lista www.carrefour.com.br/colecao/14096?map=productClusterIds, válido por tempo indeterminado ou enquanto durarem os nossos estoques. Condição elegível somente para produtos anunciados, vendidos e entregues pelo Carrefour.com, com entrega sob responsabilidade da Lojas Parceira Samsung (Marketplace). Preços exclusivos do site.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":56,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[{\\\"offset\\\":159,\\\"length\\\":56,\\\"key\\\":2}],\\\"data\\\":{}},{\\\"key\\\":\\\"e7obo\\\",\\\"text\\\":\\\"Regras para Seleção de Eletrodomésticos e TVs Samsung com Frete Grátis\\\\n*Condição de Frete Grátis para as Regiões Sul e Sudeste em Seleção de Eletrodomésticos e TVs da loja parceira Samsung da lista www.carrefour.com.br/colecao/15566?map=productClusterIds, válido por tempo indeterminado ou enquanto durarem os nossos estoques. Condição elegível somente para produtos anunciados, vendidos e entregues pelo Carrefour.com, com entrega sob responsabilidade da Lojas Parceira Samsung (Marketplace). Preços exclusivos do site.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":70,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[{\\\"offset\\\":198,\\\"length\\\":56,\\\"key\\\":3}],\\\"data\\\":{}},{\\\"key\\\":\\\"9lo5k\\\",\\\"text\\\":\\\"No Carrefour Internacional você encontra produtos importados que sempre quis ter, mas nunca conseguiu viajar para comprar.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":3,\\\"length\\\":23,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"5a5pg\\\",\\\"text\\\":\\\"Prazos: Como o produto irá percorrer o mundo todo para chegar em sua casa, pode ser que demore um pouco mais que o normal, então fique ligado no prazo informado no carrinho de compras.\\\\nNão se esqueça de guardar o código de rastreio que você receberá por e-mail. Assim você conseguirá acompanhar de pertinho todo o percurso da sua encomenda, combinado?\\\\nA entrega é sempre das 8h às 21h e o prazo é contado em dias úteis. Mas podem acontecer entregas excepcionais em fins de semana ou feriados.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":7,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"30v45\\\",\\\"text\\\":\\\"\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"en2mm\\\",\\\"text\\\":\\\"Taxas: Preciso pagar alguma taxa?\\\\nToda compra internacional pode ser cobrada pela Receita Federal do imposto de importação e do ICMS e, pelos Correios, do despacho postal.\\\\nDá sempre uma conferida no código de rastreamento para saber se sua compra está aguardando pagar alguma dessas taxas para ser liberada na alfândega, tá?\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":6,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"3v29e\\\",\\\"text\\\":\\\"\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"6bjmf\\\",\\\"text\\\":\\\"Devolução: Ocorreu algum imprevisto?\\\\nCaso você receba um produto internacional diferente do comprado ou se arrependa de tê-lo adquirido, você poderá cancelar a compra em até 7 dias corridos contados da entrega do produto.\\\\nFique tranquilo, que o Carrefour garante o seu dinheiro de volta.\\\\nNo caso de dano ou defeito você terá 90 dias de garantia para registrar sua solicitação. Ambas as solicitações deverão ser feitas através do SAC, para conseguirmos efetuar os processos necessários, incluindo cancelamento e reembolso do valor.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":10,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"8osjb\\\",\\\"text\\\":\\\"\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"7nbbl\\\",\\\"text\\\":\\\"Regras para entrega a partir de 4H\\\\nCondição elegível somente para produtos selecionados, vendidos e entregues pelo Carrefour.com.\\\\nConsulte seu CEP, ação válida por tempo indeterminado.\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[{\\\"offset\\\":0,\\\"length\\\":34,\\\"style\\\":\\\"BOLD\\\"}],\\\"entityRanges\\\":[],\\\"data\\\":{}}],\\\"entityMap\\\":{\\\"0\\\":{\\\"type\\\":\\\"LINK\\\",\\\"mutability\\\":\\\"MUTABLE\\\",\\\"data\\\":{\\\"href\\\":\\\"http://www.carrefour.com.br/colecao/15461?map=productClusterIds\\\",\\\"url\\\":\\\"http://www.carrefour.com.br/colecao/15461?map=productClusterIds\\\"}},\\\"1\\\":{\\\"type\\\":\\\"LINK\\\",\\\"mutability\\\":\\\"MUTABLE\\\",\\\"data\\\":{\\\"href\\\":\\\"http://www.carrefour.com.br/colecao/13532?map=productClusterIds\\\",\\\"url\\\":\\\"http://www.carrefour.com.br/colecao/13532?map=productClusterIds\\\"}},\\\"2\\\":{\\\"type\\\":\\\"LINK\\\",\\\"mutability\\\":\\\"MUTABLE\\\",\\\"data\\\":{\\\"href\\\":\\\"http://www.carrefour.com.br/colecao/14096?map=productClusterIds\\\",\\\"url\\\":\\\"http://www.carrefour.com.br/colecao/14096?map=productClusterIds\\\"}},\\\"3\\\":{\\\"type\\\":\\\"LINK\\\",\\\"mutability\\\":\\\"MUTABLE\\\",\\\"data\\\":{\\\"href\\\":\\\"http://www.carrefour.com.br/colecao/15566?map=productClusterIds\\\",\\\"url\\\":\\\"http://www.carrefour.com.br/colecao/15566?map=productClusterIds\\\"}}}}\",\"1727791158734\",\"Modal\",\"seo\",{\"_295\":296,\"_298\":299},\"siteMetadataWithSlug\",{\"_48\":-5,\"_297\":-5},\"description\",\"openGraph\",{\"_48\":-5,\"_297\":-5,\"_300\":-5},\"thumbnail\",\"footerData\",{\"_24\":303},{\"_28\":304,\"_305\":306},[],\"menu\",{\"_307\":308,\"_422\":423,\"_433\":434,\"_491\":492,\"_512\":513},\"menuFooter\",{\"_309\":310},\"menuItems\",[311,341,360,389],{\"_312\":313,\"_41\":340},\"footerLinks\",[314,317,320,323,326,328,331,334,337],{\"_36\":315,\"_41\":316},\"https://www.carrefour.com.br/account#crfimt=home|shop|rodape|Minha-conta|26062024|1\",\"Minha Conta\",{\"_36\":318,\"_41\":319},\"https://www.carrefour.com.br/account/#orders#crfimt=home|shop|rodape|Meus-pedidos|26062024|2\",\"Meus pedidos\",{\"_36\":321,\"_41\":322},\"https://www.carrefour.com.br/localizador-de-lojas#crfimt=home|shop|rodape|Encontre-uma-loja|26062024|3\",\"Encontre uma loja\",{\"_36\":324,\"_41\":325},\"https://www.carrefour.com.br/atendimento#crfimt=home|shop|rodape|Central-de-Atendimento|26062024|4\",\"Central de Atendimento\",{\"_36\":327,\"_41\":102},\"https://aquisicao.carrefoursolucoes.com.br/?utm_source=ecom\u0026utm_medium=footer-shopping\u0026utm_campaign=fluxo_aquis_banco/cartao-carrefour\",{\"_36\":329,\"_41\":330},\"https://www.carrefour.com.br/marketplace/faq#crfimt=home|shop|rodape|Perguntas-frequentes|26062024|14\",\"Perguntas frequentes\",{\"_36\":332,\"_41\":333},\"https://www.carrefour.com.br/marketplace/denunciar-produtos#crfimt=home|shop|rodape|Perguntas-frequentes|26062024|6\",\"Denunciar Produtos Marketplace\",{\"_36\":335,\"_41\":336},\"https://www.consumidor.gov.br/#crfimt=home|shop|rodape|Consumidor.gov|26062024|8\",\"Consumidor.gov\",{\"_36\":338,\"_41\":339},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/a0e37bd3-5e94-4595-b858-7418be7f2d39___c2e738e3c9eef609f5b4cb54afdbf0d8.pdf\",\"Compromisso Carrefour\",\"Atendimentos\",{\"_312\":342,\"_41\":359},[343,346,349,352,355,358],{\"_36\":344,\"_41\":345},\"https://www.carrefour.com.br/account#/lists#crfimt=home|shop|rodape|Meus-favoritos|26062024|10\",\"Meus favoritos\",{\"_41\":347,\"_36\":348},\"Garantia Estendida\",\"https://www.carrefour.com.br/servicos/garantia-estendida#crfimt=home|shop|rodape|Garantia-Estendida|26062024|11\",{\"_36\":350,\"_41\":351},\"https://www.carrefour.com.br/marketplace#crfimt=home|shop|rodape|marktplace|26062024|12\",\"Marketplace\",{\"_36\":353,\"_41\":354},\"https://www.carrefour.com.br/marketplace/universidade#crfimt=home|shop|rodape|Apoio-ao-seller|26062024|12\",\"Apoio ao seller\",{\"_36\":356,\"_41\":357},\"https://www.carrefour.com.br/marketplace#crfimt=home|shop|rodape|Institucional|26062024|13\",\"Institucional\",{\"_36\":329,\"_41\":330},\"Serviços\",{\"_312\":361,\"_41\":357},[362,365,368,371,374,377,380,383,386],{\"_36\":363,\"_41\":364},\"https://www.grupocarrefourbrasil.com.br/\",\"Grupo Carrefour\",{\"_36\":366,\"_41\":367},\"https://www.carrefour.com.br/trabalhe-conosco#crfimt=home|shop|rodape|Trabalhe-conosco|26062024|16\",\"Trabalhe conosco\",{\"_36\":369,\"_41\":370},\"https://carrefourbr.vteximg.com.br/arquivos/politicapdf.pdf#crfimt=home|shop|rodape|Diversidade|26062024|17\",\"Diversidade\",{\"_36\":372,\"_41\":373},\"https://cybercook.com.br/#crfimt=home|shop|rodape|CyberCook|26062024|18\",\"CyberCook\",{\"_36\":375,\"_41\":376},\"https://www.carrefour.com.br/blog/dica-amiga#crfimt=home|shop|rodape|Blog-Dica-Amiga|26062024|19\",\"Blog Dica Amiga\",{\"_36\":378,\"_41\":379},\"https://www.carrefour.com.br/afroempreendedores#crfimt=home|shop|rodape|Afroempreendedores|26062024|20\",\"Afroempreendedores\",{\"_36\":381,\"_41\":382},\"https://www.carrefour.com.br/mapa-do-site#crfimt=home|shop|rodape|Mapa-do-Site|26062024|21\",\"Mapa do Site\",{\"_36\":384,\"_41\":385},\"https://www.carrefour.com.br/produtos-carrefour#crfimt=home|shop|rodape|Garantia-de-Origem|26062024|22\",\"Garantia de Origem\",{\"_36\":387,\"_41\":388},\"https://www.carrefour.com.br/black-friday#crfimt=home|shop|rodape|Black-Friday|26062024|23\",\"Black Friday\",{\"_312\":390,\"_41\":421},[391,394,397,400,403,406,409,412,415,418],{\"_41\":392,\"_36\":393},\"Política de entregas\",\"https://carrefour.com.br/politica-de-entregas\",{\"_36\":395,\"_41\":396},\"https://www.carrefour.com.br/guia-de-seguranca#crfimt=home|shop|rodape|Guia-de-Seguran%C3%A7a|26062024|25\",\"Guia de Segurança\",{\"_41\":398,\"_36\":399},\"Política de Cancelamento e Ressarcimento\",\"https://www.carrefour.com.br/politica-de-cancelamento-e-ressarcimento#crfimt=home|shop|rodape|Pol%C3%ADtica-de-Cancelamento-e-Ressarcimento|26062024|26\",{\"_41\":401,\"_36\":402},\"Política Retire na Loja - Não Alimentar\",\"https://www.carrefour.com.br/politica-de-retirada-cancelamento-trocas-e-devolucoes-retire-em-loja#crfimt=home|shop|rodape|Politica-Retire-na-Loja---Nao-Alimentar|26062024|27\",{\"_41\":404,\"_36\":405},\"Política de Produtos Proibidos E-Commerce Carrefour\",\"https://www.carrefour.com.br/politica-de-produtos-proibidos#crfimt=home|shop|rodape|Politica-de-Produtos-Proibidos-E-Commerce-Carrefour|26062024|28\",{\"_41\":407,\"_36\":408},\"Política de instalação de pneus\",\"https://www.carrefour.com.br/termo-de-instalacoes-pneus#crfimt=home|shop|rodape|Pol%C3%ADtica-de-instalacao-de-pneus|26062024|29\",{\"_41\":410,\"_36\":411},\"Termos de Uso\",\"https://www.carrefour.com.br/termos-de-uso#crfimt=home|shop|rodape|Termos-de-Uso|26062024|30\",{\"_41\":413,\"_36\":414},\"Central de Privacidade\",\"https://www.carrefour.com.br/central-de-privacidade#crfimt=home|shop|rodape|Central-de-Privacidade|26062024|31\",{\"_41\":416,\"_36\":417},\"Política de Privacidade\",\"https://www.carrefour.com.br/institucional/politicas-carrefour/politica-de-privacidade-carrefour#crfimt=home|shop|rodape|Pol%C3%ADtica-de-Privacidade|26062024|32\",{\"_41\":419,\"_36\":420},\"Política de Uso e de Repressão e Prevenção à Venda de Produtos Ilegais\",\"https://www.carrefour.com.br/politica-de-uso-repressao-e-prevencao-a-venda-de-produtos-ilegais#crfimt=home|shop|rodape|Politica-de-Uso-e-de-Repressao-e-Prevencao-a-Venda-de-Produtos-Ilegais|26062024|33\",\"Políticas Carrefour\",\"contactMenu\",{\"_309\":424,\"_431\":432},[425,428],{\"_41\":426,\"_36\":427},\"11 3004-2222\",\"tel:1130042222\",{\"_41\":429,\"_36\":430},\"0800-718-2222\",\"tel:08007182222\",\"bussinessHours\",\"De segunda a domingo, das 08 às 21h.\",\"paymentMethods\",{\"_435\":436,\"_468\":469},\"creditCard\",[437,441,444,447,450,453,456,459,462,465],{\"_438\":439,\"_34\":440},\"icon\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/1bd6e0e1-589a-464c-ae5a-6d7338ba8a11___172a42e72a11a69986c163db638da364.svg\",\"Mastercard\",{\"_438\":442,\"_34\":443},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/0590601c-3995-4177-965a-60af64e4527b___d75c2d1e21210c45879cb2c0a7ad4490.svg\",\"Visa\",{\"_438\":445,\"_34\":446},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ea1a6930-fd06-47eb-9476-d657de035975___38b5f7f20298384b7e31929c4e9dcbd6.svg\",\"Elo\",{\"_438\":448,\"_34\":449},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/a444b850-b85d-41e6-b818-d96f1ef86263___cb60ea39faca05abdaa6b8e5af14f62b.svg\",\"Carrefour\",{\"_438\":451,\"_34\":452},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/e05d36b6-afe0-4f26-8f49-8c20b21ddeb0___463bd9188dfae0d80cbc0e3e4f031307.svg\",\"Diners\",{\"_34\":454,\"_438\":455},\"American Express\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/07be0868-4274-4aff-8b0c-d02307d06922___1dac6be5a7a3ede888213bef499134da.svg\",{\"_438\":457,\"_34\":458},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/6e58820f-503f-4158-ad1a-5d269da08123___d40bda99242e6a7c446b4afdaa1f89a5.svg\",\"Boleto\",{\"_438\":460,\"_34\":461},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/234a6af6-1e5f-4c2d-860d-41436b2b7991___8b2506c84078e9dd3e8f6e40d5d5c2d6.svg\",\"Vale Troca\",{\"_438\":463,\"_34\":464},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/c0014193-b52e-4262-b5db-aa380181cd11___18b7220f390f28433864d265c11f228f.svg\",\"Cupom de Desconto\",{\"_438\":466,\"_34\":467},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/4b9f10b4-f6fc-4dc9-9f2f-17cc6e4e18d4___350228ac9a4051372b32a5418cb8a397.svg\",\"Pix\",\"debitCard\",[470,473,476,479,482,485,488],{\"_34\":471,\"_438\":472},\"Itaú\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/abcc8540-6fd8-478f-aa12-cf1486a792ee___cbb2ca5b5a196cbb5daca8af9566b174.svg\",{\"_34\":474,\"_438\":475},\"Bradesco\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/3b98fc3b-c0a3-4aa9-b0f3-d4b07f6b549e___51f5a104af84c83846b485a773b8afb5.svg\",{\"_438\":477,\"_34\":478},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/5dc7d383-5992-4bba-b7e6-c43f45bb5f2e___f0b471f699e56d092a66d6ba65efab6d.svg\",\"Santander\",{\"_34\":480,\"_438\":481},\"Nubank\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/d4722670-205b-40a3-8f0d-b9d15bbd7cba___f90be9d03e6fc272b52bd1d8e2e8038b.svg\",{\"_438\":483,\"_34\":484},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/8840924e-033e-4434-ac4e-5f43b34e73f6___50bf4a9f02fa8fc8763ca9e774146a01.svg\",\"Original\",{\"_438\":486,\"_34\":487},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ccd0d1c4-a1d4-48b6-9c1a-7942d288a5cd___71ed28bb1da71664d599d47a2011aece.svg\",\"C6 Bank\",{\"_438\":489,\"_34\":490},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/ce605433-d389-4822-9bc3-f5d1233671b1___4b387b9489585955a74e106290f5318d.svg\",\"Banco Inter\",\"socialNetwork\",{\"_493\":494},\"socialNetworkItem\",[495,500,504,508],{\"_438\":496,\"_497\":498,\"_34\":499},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/98a4a572-a233-4f80-8354-035dd874d0cb___05775e3aa2f571826034d77b0c481c93.svg\",\"link\",\"https://www.facebook.com/CarrefourBR\",\"Facebook\",{\"_438\":501,\"_497\":502,\"_34\":503},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/8bc4d926-7ce4-4965-854f-cfb8ef248272___788eae49be27c6e1fcb26785a794756c.svg\",\"https://www.x.com/CarrefourBrasil\",\"X\",{\"_438\":505,\"_497\":506,\"_34\":507},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/245f2eee-f986-4c83-9c02-9a78c3e59210___4f73dad68463ded6d440ef4bd1da80e1.svg\",\"https://www.instagram.com/CarrefourBrasil\",\"Instagram\",{\"_438\":509,\"_497\":510,\"_34\":511},\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/56b7fa7d-e988-44b4-ae7a-cf0feac77dc1___c626cf071a1c767907025694423c1f51.svg\",\"https://www.youtube.com/user/CarrefourBrasil\",\"Youtube\",\"addressInfo\",{\"_289\":514},\"{\\\"blocks\\\":[{\\\"key\\\":\\\"5b04v\\\",\\\"text\\\":\\\"Carrefour Comércio e Indústria Ltda: Via de Acesso Norte, Km 38, nº 420, Empresarial Gato Preto, Cajamar - SP CEP 07799-100 | CNPJ: 45.543.915/0846-95\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"3as39\\\",\\\"text\\\":\\\"Envio de documentos administrativos e jurídicos: Avenida Tucunaré, nº 125 - Tamboré, Barueri, SP | CEP 06460-020\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[],\\\"data\\\":{}},{\\\"key\\\":\\\"fs3an\\\",\\\"text\\\":\\\"atendimento@carrefour.com.br | Mapa do Site\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[{\\\"offset\\\":31,\\\"length\\\":12,\\\"key\\\":0}],\\\"data\\\":{}},{\\\"key\\\":\\\"834se\\\",\\\"text\\\":\\\"https://www.carrefour.com.br/mapa-do-site\\\",\\\"type\\\":\\\"unstyled\\\",\\\"depth\\\":0,\\\"inlineStyleRanges\\\":[],\\\"entityRanges\\\":[],\\\"data\\\":{}}],\\\"entityMap\\\":{\\\"0\\\":{\\\"type\\\":\\\"LINK\\\",\\\"mutability\\\":\\\"MUTABLE\\\",\\\"data\\\":{\\\"url\\\":\\\"https://www.carrefour.com.br/mapa-do-site\\\"}}}}\",\"headerData\",{\"_24\":517},{\"_28\":518,\"_305\":2277},[519,666,831,936,1094,1248,1405,1543,1665,1802,1896,2004,2105],{\"_26\":520,\"_41\":521,\"_22\":522},\"1750688760894\",\"MenuDepartment\",{\"_523\":524,\"_526\":527,\"_41\":665,\"_36\":525},\"ads\",{\"_36\":525},\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches#crfint=hm|header-menu-departamentos|Celulares-Smartphones-e-Smartwatches|1\",\"subCategories\",[528,571,591,615,643],{\"_526\":529,\"_41\":569,\"_36\":570},[530,534,538,542,546,550,554,558,562,566],{\"_41\":531,\"_36\":532,\"_526\":533},\"Samsung\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartphones/samsung?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/smartphones\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|smartphones_samsung|2\",[],{\"_41\":535,\"_36\":536,\"_526\":537},\"Apple\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartphones/apple?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/smartphones\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|smartphones_apple|3\",[],{\"_41\":539,\"_36\":540,\"_526\":541},\"Motorola\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartphones/motorola?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/smartphones\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|smartphones_motorola|4\",[],{\"_41\":543,\"_36\":544,\"_526\":545},\"Asus\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartphones/asus?initialMap=category-1,category-2\u0026initialQuery=celulares-smartphones-e-smartwatches/smartphones\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|smartphones_asus|5\",[],{\"_41\":547,\"_36\":548,\"_526\":549},\"Xiaomi\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartphones/xiaomi?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/smartphones\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|smartphones_xiaomi|6\",[],{\"_41\":551,\"_36\":552,\"_526\":553},\"LG\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartphones/lg?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,brand#crfint=hm-tlink|celulares-e-smartphones|smartphones_lg|7\",[],{\"_41\":555,\"_36\":556,\"_526\":557},\"Celulares\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/celulares#crfint=hm-tlink|celulares-e-smartphones|celulares|1\",[],{\"_41\":559,\"_36\":560,\"_526\":561},\"Multilaser\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/celulares/multilaser?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/celulares\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|celulares_multilaser|2\",[],{\"_41\":563,\"_36\":564,\"_526\":565},\"Alcatel\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/celulares/alcatel?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/celulares\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|celulares_alcatel|3\",[],{\"_41\":551,\"_36\":567,\"_526\":568},\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/celulares/lg?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/celulares\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|celulares_lg|4\",[],\"Smartphones\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartphones#crfint=hm-tlink|celulares-e-smartphones|smartphones|1\",{\"_526\":572,\"_41\":589,\"_36\":590},[573,577,581,585],{\"_41\":574,\"_36\":575,\"_526\":576},\"Quadrupla\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/4?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,quantidade-de-cameras-traseiras#crfint=hm-tlink|celulares-e-smartphones|quantidade-de-cameras_quadrupla|2\",[],{\"_41\":578,\"_36\":579,\"_526\":580},\"Tripla\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/3?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,quantidade-de-cameras-traseiras#crfint=hm-tlink|celulares-e-smartphones|quantidade-de-cameras_tripla|3\",[],{\"_41\":582,\"_36\":583,\"_526\":584},\"Dupla\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/2?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,quantidade-de-cameras-traseiras#crfint=hm-tlink|celulares-e-smartphones|quantidade-de-cameras_dupla|4\",[],{\"_41\":586,\"_36\":587,\"_526\":588},\"Simples\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/1?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,quantidade-de-cameras-traseiras#crfint=hm-tlink|celulares-e-smartphones|quantidade-de-cameras_simples|5\",[],\"Quantidade de Câmeras\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches#crfint=hm-tlink|celulares-e-smartphones|quantidade-de-cameras|1\",{\"_526\":592,\"_41\":613,\"_36\":614},[593,597,601,605,609],{\"_41\":594,\"_36\":595,\"_526\":596},\"512 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/512-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-interna#crfint=hm-tlink|celulares-e-smartphones|memoria-interna_512-gb|2\",[],{\"_41\":598,\"_36\":599,\"_526\":600},\"256 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/256-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-interna#crfint=hm-tlink|celulares-e-smartphones|memoria-interna_256-gb|3\",[],{\"_41\":602,\"_36\":603,\"_526\":604},\"128 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/128-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-interna#crfint=hm-tlink|celulares-e-smartphones|memoria-interna_128-gb|4\",[],{\"_41\":606,\"_36\":607,\"_526\":608},\"64 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/64-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-interna#crfint=hm-tlink|celulares-e-smartphones|memoria-interna_64-gb|5\",[],{\"_41\":610,\"_36\":611,\"_526\":612},\"32 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/32-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-interna#crfint=hm-tlink|celulares-e-smartphones|memoria-interna_32-gb|6\",[],\"Memória Interna\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches#crfint=hm-tlink|celulares-e-smartphones|memoria-interna|1\",{\"_526\":616,\"_41\":641,\"_36\":642},[617,621,625,629,633,637],{\"_41\":618,\"_36\":619,\"_526\":620},\"12 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/12-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-ram#crfint=hm-tlink|celulares-e-smartphones|memoria-ram_12-gb|2\",[],{\"_41\":622,\"_36\":623,\"_526\":624},\"8 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/8-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-ram#crfint=hm-tlink|celulares-e-smartphones|memoria-ram_8-gb|3\",[],{\"_41\":626,\"_36\":627,\"_526\":628},\"6 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/6-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-ram#crfint=hm-tlink|celulares-e-smartphones|memoria-ram_6-gb|4\",[],{\"_41\":630,\"_36\":631,\"_526\":632},\"4 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/4-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-ram#crfint=hm-tlink|celulares-e-smartphones|memoria-ram_4-gb|5\",[],{\"_41\":634,\"_36\":635,\"_526\":636},\"3 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/3-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-ram#crfint=hm-tlink|celulares-e-smartphones|memoria-ram_3-gb|6\",[],{\"_41\":638,\"_36\":639,\"_526\":640},\"2 GB\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/2-gb?initialMap=c\u0026initialQuery=celulares-smartphones-e-smartwatches\u0026map=category-1,memoria-ram#crfint=hm-tlink|celulares-e-smartphones|memoria-ram_2-gb|7\",[],\"Memória Ram\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches#crfint=hm-tlink|celulares-e-smartphones|memoria-ram|1\",{\"_526\":644,\"_41\":663,\"_36\":664},[645,649,653,657,661],{\"_41\":646,\"_36\":647,\"_526\":648},\"Smartwatch Xiaomi\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartwatches/xiaomi?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/smartwatches\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|quantidade-de-cameras_smartwatch-xiaomi|2\",[],{\"_41\":650,\"_36\":651,\"_526\":652},\"Smartwatch Samsung\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartwatches/samsung?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/smartwatches\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|quantidade-de-cameras_smartwatch-samsung|3\",[],{\"_41\":654,\"_36\":655,\"_526\":656},\"Smartwatch Apple\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartwatches/apple?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/smartwatches\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|quantidade-de-cameras_smartwatch-apple|4\",[],{\"_41\":658,\"_36\":659,\"_526\":660},\"Smartwatch Champion\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartwatches/champion?initialMap=c,c\u0026initialQuery=celulares-smartphones-e-smartwatches/smartwatches\u0026map=category-1,category-2,brand#crfint=hm-tlink|celulares-e-smartphones|quantidade-de-cameras_smartwatch-champion|5\",[],{\"_41\":610,\"_36\":611,\"_526\":662},[],\"Smartwatches\",\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartwatches#crfint=hm-tlink|celulares-e-smartphones|smartwatches|1\",\"Celulares \u0026 Smartphones\",{\"_26\":667,\"_41\":521,\"_22\":668},\"1750688760895\",{\"_523\":669,\"_526\":671,\"_41\":207,\"_36\":670},{\"_36\":670},\"https://www.carrefour.com.br/eletrodomesticos?order=OrderByTopSaleDESC#crfint=hm|header-menu-departamentos|eletrodomesticos|2\",[672,700,728,756],{\"_526\":673,\"_41\":698,\"_36\":699},[674,678,682,686,690,694],{\"_41\":675,\"_36\":676,\"_526\":677},\"Geladeira Brastemp\",\"https://www.carrefour.com.br/eletrodomesticos/geladeira/brastemp?initialMap=c,c\u0026initialQuery=eletrodomesticos/geladeira\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|geladeira_brastemp|2\",[],{\"_41\":679,\"_36\":680,\"_526\":681},\"Geladeira Electrolux\",\"https://www.carrefour.com.br/eletrodomesticos/geladeira/electrolux?initialMap=c,c\u0026initialQuery=eletrodomesticos/geladeira\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|geladeira_electrolux|3\",[],{\"_41\":683,\"_36\":684,\"_526\":685},\"Geladeira Samsung\",\"https://www.carrefour.com.br/eletrodomesticos/geladeira/samsung?initialMap=c,c\u0026initialQuery=eletrodomesticos/geladeira\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|geladeira_samsung|4\",[],{\"_41\":687,\"_36\":688,\"_526\":689},\"Geladeira LG\",\"https://www.carrefour.com.br/eletrodomesticos/geladeira/lg?initialMap=c,c\u0026initialQuery=eletrodomesticos/geladeira\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|geladeira_lg|5\",[],{\"_41\":691,\"_36\":692,\"_526\":693},\"Geladeiras 1 Porta\",\"https://www.carrefour.com.br/eletrodomesticos/geladeira/1-porta?initialMap=c,c\u0026initialQuery=eletrodomesticos/geladeira\u0026map=category-1,category-2,quantidade-de-portas\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|geladeira_1-porta|6\",[],{\"_41\":695,\"_36\":696,\"_526\":697},\"Geladeiras 2 Portas\",\"https://www.carrefour.com.br/eletrodomesticos/geladeira/2-portas?initialMap=c,c\u0026initialQuery=eletrodomesticos/geladeira\u0026map=category-1,category-2,quantidade-de-portas\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|geladeira_2-portas|8\",[],\"Geladeira\",\"https://www.carrefour.com.br/eletrodomesticos/geladeira?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|geladeira|1\",{\"_526\":701,\"_41\":726,\"_36\":727},[702,706,710,714,718,722],{\"_41\":703,\"_36\":704,\"_526\":705},\"10kg\",\"https://www.carrefour.com.br/eletrodomesticos/maquina-de-lavar/capacidade-total_10%20kg?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|maquina-de-lavar_10-kg|2\",[],{\"_41\":707,\"_36\":708,\"_526\":709},\"11kg\",\"https://www.carrefour.com.br/eletrodomesticos/maquina-de-lavar/capacidade-total_11%20kg?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|maquina-de-lavar_11-kg|3\",[],{\"_41\":711,\"_36\":712,\"_526\":713},\"12kg\",\"https://www.carrefour.com.br/eletrodomesticos/maquina-de-lavar/capacidade-total_12%20kg?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|maquina-de-lavar_12-kg|4\",[],{\"_41\":715,\"_36\":716,\"_526\":717},\"13kg\",\"https://www.carrefour.com.br/eletrodomesticos/maquina-de-lavar/capacidade-total_13%20kg?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|maquina-de-lavar_13-kg|5\",[],{\"_41\":719,\"_36\":720,\"_526\":721},\"14kg\",\"https://www.carrefour.com.br/eletrodomesticos/maquina-de-lavar/capacidade-total_14%20kg?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|maquina-de-lavar_14-kg|6\",[],{\"_41\":723,\"_36\":724,\"_526\":725},\"15kg\",\"https://www.carrefour.com.br/eletrodomesticos/maquina-de-lavar/capacidade-total_15%20kg?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|maquina-de-lavar_15-kg|7\",[],\"Máquina de Lavar\",\"https://www.carrefour.com.br/eletrodomesticos/maquina-de-lavar?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|maquina-de-lavar|1\",{\"_526\":729,\"_41\":754,\"_36\":755},[730,734,738,742,746,750],{\"_41\":731,\"_36\":732,\"_526\":733},\"Fogões\",\"https://www.carrefour.com.br/eletrodomesticos/fogoes?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|fogoes|1\",[],{\"_41\":735,\"_36\":736,\"_526\":737},\"À Gás\",\"https://www.carrefour.com.br/eletrodomesticos/fogoes/fogao-a-gas?initialMap=c,c\u0026initialQuery=eletrodomesticos/fogoes\u0026map=category-1,category-2,tipo-de-fogao\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|fogoes_a-gas|2\",[],{\"_41\":739,\"_36\":740,\"_526\":741},\"Elétrico\",\"https://www.carrefour.com.br/eletrodomesticos/fogoes/fogao-eletrico?initialMap=c,c\u0026initialQuery=eletrodomesticos/fogoes\u0026map=category-1,category-2,tipo-de-fogao\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|fogoes_eletrico|3\",[],{\"_41\":743,\"_36\":744,\"_526\":745},\"Manual\",\"https://www.carrefour.com.br/eletrodomesticos/fogoes?map=c,c,specificationFilter_4638\u0026order=OrderByTopSaleDESC\u0026query=/Eletrodomesticos/Fogoes/Manual#crfint=hm-tlink|eletrodomesticos|fogoes_manual|4\",[],{\"_41\":747,\"_36\":748,\"_526\":749},\"À Lenha\",\"https://www.carrefour.com.br/eletrodomesticos/fogoes/fogao-a-lenha?initialMap=c,c\u0026initialQuery=eletrodomesticos/fogoes\u0026map=category-1,category-2,tipo-de-fogao#crfint=hm-tlink|eletrodomesticos|fogoes_a-lenha|5\",[],{\"_41\":751,\"_36\":752,\"_526\":753},\"Serviços de Instalação\",\"https://www.carrefour.com.br/servicos/instalacoes-e-manutencoes/coifa-e-depuradores/fogao-e-cooktop/lavadoras-e-secadoras/refrigerador-e-purificador?initialMap=c,c\u0026initialQuery=servicos/instalacoes-e-manutencoes\u0026map=category-1,category-2,category-3,category-3,category-3,category-3\",[],\"Lava e Seca\",\"https://www.carrefour.com.br/eletrodomesticos/lava-e-seca?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|maquina-de-lavar_lava-e-seca|8\",{\"_526\":757,\"_41\":829,\"_36\":830},[758,762,766,770,774,778,782,810,825],{\"_41\":759,\"_36\":760,\"_526\":761},\"Micro-ondas Electrolux\",\"https://www.carrefour.com.br/eletrodomesticos/micro-ondas/electrolux?initialMap=c,c\u0026initialQuery=eletrodomesticos/micro-ondas\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|micro-ondas_electrolux|2\",[],{\"_41\":763,\"_36\":764,\"_526\":765},\"Micro-ondas Philco\",\"https://www.carrefour.com.br/eletrodomesticos/micro-ondas/philco?initialMap=c,c\u0026initialQuery=eletrodomesticos/micro-ondas\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|micro-ondas_philco|3\",[],{\"_41\":767,\"_36\":768,\"_526\":769},\"Micro-ondas Panasonic\",\"https://www.carrefour.com.br/eletrodomesticos/micro-ondas/panasonic?initialMap=c,c\u0026initialQuery=eletrodomesticos/micro-ondas\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|micro-ondas_panasonic|4\",[],{\"_41\":771,\"_36\":772,\"_526\":773},\"Micro-ondas LG\",\"https://www.carrefour.com.br/eletrodomesticos/micro-ondas/lg?initialMap=c,c\u0026initialQuery=eletrodomesticos/micro-ondas\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|micro-ondas_lg|5\",[],{\"_41\":775,\"_36\":776,\"_526\":777},\"Micro-ondas de mesa\",\"https://www.carrefour.com.br/eletrodomesticos/micro-ondas/de-mesa?initialMap=c,c\u0026initialQuery=eletrodomesticos/micro-ondas\u0026map=category-1,category-2,tipo-de-microondas\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|micro-ondas_de-mesa|6\",[],{\"_41\":779,\"_36\":780,\"_526\":781},\"Micro-ondas de embutir\",\"https://www.carrefour.com.br/eletrodomesticos/micro-ondas/de-embutir?initialMap=c,c\u0026initialQuery=eletrodomesticos/micro-ondas\u0026map=category-1,category-2,tipo-de-microondas\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|micro-ondas_de-embutir|7\",[],{\"_41\":783,\"_36\":784,\"_526\":785},\"Coifas e Depuradores\",\"https://www.carrefour.com.br/eletrodomesticos/coifas-e-depuradores?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|coifas-e-depuradores|1\",[786,790,794,798,802,806],{\"_41\":787,\"_36\":788,\"_526\":789},\"Coifas\",\"https://www.carrefour.com.br/eletrodomesticos/coifas-e-depuradores/embutir/ilha/parede/vidro?initialMap=c\u0026initialQuery=eletrodomesticos\u0026map=category-1,category-2,tipo-de-coifa,tipo-de-coifa,tipo-de-coifa,tipo-de-coifa\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|coifas-e-depuradores_coifas|2\",[],{\"_41\":791,\"_36\":792,\"_526\":793},\"Depuradores\",\"https://www.carrefour.com.br/eletrodomesticos/coifas-e-depuradores/embutir/parede/sobrepor?initialMap=c,c\u0026initialQuery=eletrodomesticos/coifas-e-depuradores\u0026map=category-1,category-2,tipo-de-depurador,tipo-de-depurador,tipo-de-depurador\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|coifas-e-depuradores_depuradores|3\",[],{\"_41\":795,\"_36\":796,\"_526\":797},\"Coifas e Depuradores Brastemp\",\"https://www.carrefour.com.br/eletrodomesticos/coifas-e-depuradores/brastemp?initialMap=c,c\u0026initialQuery=eletrodomesticos/coifas-e-depuradores\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|coifas-e-depuradores_brastemp|4\",[],{\"_41\":799,\"_36\":800,\"_526\":801},\"Coifas e Depuradores Electrolux\",\"https://www.carrefour.com.br/eletrodomesticos/coifas-e-depuradores/electrolux?initialMap=c,c\u0026initialQuery=eletrodomesticos/coifas-e-depuradores\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|coifas-e-depuradores_electrolux|5\",[],{\"_41\":803,\"_36\":804,\"_526\":805},\"Coifas e Depuradores Fischer\",\"https://www.carrefour.com.br/eletrodomesticos/coifas-e-depuradores/fischer?initialMap=c,c\u0026initialQuery=eletrodomesticos/coifas-e-depuradores\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|coifas-e-depuradores_fischer|6\",[],{\"_41\":807,\"_36\":808,\"_526\":809},\"Coifas e Depuradores Tramontina\",\"https://www.carrefour.com.br/eletrodomesticos/coifas-e-depuradores/tramontina?initialMap=c,c\u0026initialQuery=eletrodomesticos/coifas-e-depuradores\u0026map=category-1,category-2,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|coifas-e-depuradores_tramontina|7\",[],{\"_41\":811,\"_36\":812,\"_526\":813},\"Cooktop\",\"https://www.carrefour.com.br/eletrodomesticos/cooktop?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|cooktop|1\",[814,818,821],{\"_41\":815,\"_36\":816,\"_526\":817},\"A Gás\",\"https://www.carrefour.com.br/eletrodomesticos/cooktop/a-gas?initialMap=c,c\u0026initialQuery=eletrodomesticos/cooktop\u0026map=category-1,category-2,tipo-de-cooktop\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|cooktop_a-gas|2\",[],{\"_41\":739,\"_36\":819,\"_526\":820},\"https://www.carrefour.com.br/eletrodomesticos/cooktop/eletrico?initialMap=c,c\u0026initialQuery=eletrodomesticos/cooktop\u0026map=category-1,category-2,tipo-de-cooktop\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|cooktop_eletrico|3\",[],{\"_41\":822,\"_36\":823,\"_526\":824},\"Indução\",\"https://www.carrefour.com.br/eletrodomesticos/cooktop/inducao?initialMap=c,c\u0026initialQuery=eletrodomesticos/cooktop\u0026map=category-1,category-2,tipo-de-cooktop\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|cooktop_inducao|4\",[],{\"_41\":826,\"_36\":827,\"_526\":828},\"Bebedouro e Purificador de Água\",\"https://www.carrefour.com.br/eletrodomesticos/bebedouro-e-purificador-de-agua?initialMap=c\u0026initialQuery=eletrodomesticos\u0026map=category-1,category-2\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|eletroportateis|bebedouro-e-purificador-de-agua|1\",[],\"Micro-ondas\",\"https://www.carrefour.com.br/eletrodomesticos/micro-ondas?order=OrderByTopSaleDESC#crfint=hm-tlink|eletrodomesticos|micro-ondas|1\",{\"_26\":832,\"_41\":521,\"_22\":833},\"1750688760896\",{\"_523\":834,\"_526\":836,\"_41\":935,\"_36\":835},{\"_36\":835},\"https://www.carrefour.com.br/tvs-e-video#crfint=hm|header-menu-departamentos|tv-e-audio|3\",[837,861,885,907,931],{\"_526\":838,\"_41\":859,\"_36\":860},[839,843,847,851,855],{\"_41\":840,\"_36\":841,\"_526\":842},\"8K\",\"https://www.carrefour.com.br/tvs-e-video/tvs/8k?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,category-2,resolucao#crfint=hm-tlink|tvs-e-video|resolucao_8k|2\",[],{\"_41\":844,\"_36\":845,\"_526\":846},\"4K\",\"https://www.carrefour.com.br/tvs-e-video/tvs/4k?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,category-2,resolucao#crfint=hm-tlink|tvs-e-video|resolucao_4k|3\",[],{\"_41\":848,\"_36\":849,\"_526\":850},\"UHD\",\"https://www.carrefour.com.br/tvs-e-video/tvs/uhd?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,category-2,resolucao#crfint=hm-tlink|tvs-e-video|resolucao_uhd|4\",[],{\"_41\":852,\"_36\":853,\"_526\":854},\"Full HD\",\"https://www.carrefour.com.br/tvs-e-video/tvs/full-hd?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,category-2,resolucao#crfint=hm-tlink|tvs-e-video|resolucao_full-hd|5\",[],{\"_41\":856,\"_36\":857,\"_526\":858},\"HD\",\"https://www.carrefour.com.br/tvs-e-video/tvs/hd?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,category-2,resolucao#crfint=hm-tlink|tvs-e-video|resolucao_hd|6\",[],\"Resolução\",\"https://www.carrefour.com.br/tvs-e-video/tvs?initialMap=c\u0026initialQuery=tvs-e-video#crfint=hm-tlink|tvs-e-video|resolucao|1\",{\"_526\":862,\"_41\":883,\"_36\":884},[863,867,871,875,879],{\"_41\":864,\"_36\":865,\"_526\":866},\"Acima de 60\\\"\",\"https://www.carrefour.com.br/tvs-e-video/60-polegadas/65-polegadas/70-polegadas/75-polegadas/77-polegadas/82-polegadas/85-polegadas?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,polegadas,polegadas,polegadas,polegadas,polegadas,polegadas,polegadas#crfint=hm-tlink|tvs-e-video|tamanho-de-tela_acima-de-60|2\",[],{\"_41\":868,\"_36\":869,\"_526\":870},\"De 50\\\" a 59\\\"\",\"https://www.carrefour.com.br/tvs-e-video/tvs/50-polegadas/55-polegadas/58-polegadas?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,category-2,polegadas,polegadas,polegadas#crfint=hm-tlink|tvs-e-video|tamanho-de-tela_de-50-a-59|3\",[],{\"_41\":872,\"_36\":873,\"_526\":874},\"De 44\\\" a 49\\\"\",\"https://www.carrefour.com.br/tvs-e-video/48-polegadas?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,polegadas#crfint=hm-tlink|tvs-e-video|tamanho-de-tela_de-44-a-49|4\",[],{\"_41\":876,\"_36\":877,\"_526\":878},\"De 33\\\" a 43\\\"\",\"https://www.carrefour.com.br/tvs-e-video/tvs/39-polegadas/40-polegadas/43-polegadas?initialMap=c,c\u0026initialQuery=tvs-e-video/tvs\u0026map=category-1,category-2,polegadas,polegadas,polegadas#crfint=hm-tlink|tvs-e-video|tamanho-de-tela_de-33-a-43|5\",[],{\"_41\":880,\"_36\":881,\"_526\":882},\"Até 32\\\"\",\"https://www.carrefour.com.br/tvs-e-video/tvs/19-polegadas/23-6-polegadas/32-polegadas?initialMap=c,c\u0026initialQuery=tvs-e-video/tvs\u0026map=category-1,category-2,polegadas,polegadas,polegadas#crfint=hm-tlink|tvs-e-video|tamanho-de-tela_ate-32|6\",[],\"Tamanho de Tela\",\"https://www.carrefour.com.br/tvs-e-video/tvs?initialMap=c\u0026initialQuery=tvs-e-video#crfint=hm-tlink|tvs-e-video|tamanho-de-tela|1\",{\"_526\":886,\"_41\":905,\"_36\":906},[887,890,893,897,901],{\"_41\":531,\"_36\":888,\"_526\":889},\"https://www.carrefour.com.br/tvs-e-video/tvs/samsung?map=b#crfint=hm-tlink|tvs-e-video|marcas_samsung|2\",[],{\"_41\":551,\"_36\":891,\"_526\":892},\"https://www.carrefour.com.br/tvs-e-video/tvs/lg?initialMap=c,c\u0026initialQuery=tvs-e-video/tvs\u0026map=category-1,category-2,brand#crfint=hm-tlink|tvs-e-video|marcas_lg|3\",[],{\"_41\":894,\"_36\":895,\"_526\":896},\"Philco\",\"https://www.carrefour.com.br/tvs-e-video/tvs/philco?map=b#crfint=hm-tlink|tvs-e-video|marcas_philco|4\",[],{\"_41\":898,\"_36\":899,\"_526\":900},\"Toshiba\",\"https://www.carrefour.com.br/tvs-e-video/tvs/toshiba?map=b#crfint=hm-tlink|tvs-e-video|marcas_toshiba|8\",[],{\"_41\":902,\"_36\":903,\"_526\":904},\"TCL\",\"https://www.carrefour.com.br/tvs-e-video/tcl?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,brand#crfint=hm-tlink|tvs-e-video|marcas_tcl|6\",[],\"Marcas\",\"https://www.carrefour.com.br/tvs-e-video/tvs?initialMap=c\u0026initialQuery=tvs-e-video#crfint=hm-tlink|tvs-e-video|marcas|1\",{\"_526\":908,\"_41\":929,\"_36\":930},[909,913,917,921,925],{\"_41\":910,\"_36\":911,\"_526\":912},\"Nanocell\",\"https://www.carrefour.com.br/tvs-e-video/tvs/nanocell?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,category-2,tecnologia#crfint=hm-tlink|tvs-e-video|tecnologia-de-tela_nanocell|2\",[],{\"_41\":914,\"_36\":915,\"_526\":916},\"Neo QLED\",\"https://www.carrefour.com.br/tvs-e-video/tvs/neo-qled?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,category-2,tecnologia#crfint=hm-tlink|tvs-e-video|tecnologia-de-tela_neo-qled|3\",[],{\"_41\":918,\"_36\":919,\"_526\":920},\"OLED\",\"https://www.carrefour.com.br/tvs-e-video/tvs/oled?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,category-2,tecnologia#crfint=hm-tlink|tvs-e-video|tecnologia-de-tela_qled|4\",[],{\"_41\":922,\"_36\":923,\"_526\":924},\"QNED\",\"https://www.carrefour.com.br/tvs-e-video/tvs/qned?initialMap=c\u0026initialQuery=tvs-e-video\u0026map=category-1,category-2,tecnologia#crfint=hm-tlink|tvs-e-video|tecnologia-de-tela_qned|5\",[],{\"_41\":926,\"_36\":927,\"_526\":928},\"DLED\",\"https://www.carrefour.com.br/tvs-e-video/tvs/dled?initialMap=c,c\u0026initialQuery=tvs-e-video/tvs\u0026map=category-1,category-2,tecnologia#crfint=hm-tlink|tvs-e-video|tecnologia-de-tela_dled|6\",[],\"Tecnologia de Tela\",\"https://www.carrefour.com.br/tvs-e-video/tvs?initialMap=c\u0026initialQuery=tvs-e-video#crfint=hm-tlink|tvs-e-video|tecnologia-de-tela|1\",{\"_526\":932,\"_41\":933,\"_36\":934},[],\"Instalação de TVs e Home Theater\",\"https://www.carrefour.com.br/servicos/instalacoes-e-manutencoes/tv-e-home-theater\",\"Tvs e Vídeo\",{\"_26\":937,\"_41\":521,\"_22\":938},\"1750688760897\",{\"_523\":939,\"_526\":941,\"_41\":220,\"_36\":940},{\"_36\":940},\"https://www.carrefour.com.br/informatica?order=OrderByTopSaleDESC#crfint=hm|header-menu-departamentos|informatica|4\",[942,974,1005,1036,1067],{\"_526\":943,\"_41\":972,\"_36\":973},[944,948,952,956,960,964,968],{\"_41\":945,\"_36\":946,\"_526\":947},\"Notebook AMD\",\"https://www.carrefour.com.br/informatica/notebook/amd?initialMap=c,c\u0026initialQuery=informatica/notebook\u0026map=category-1,category-2,processador\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|notebook_amd|2\",[],{\"_41\":949,\"_36\":950,\"_526\":951},\"Notebook Core i3\",\"https://www.carrefour.com.br/informatica/notebook/intel-core-i3?initialMap=c,c\u0026initialQuery=informatica/notebook\u0026map=category-1,category-2,processador\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|notebook_core-i3|3\",[],{\"_41\":953,\"_36\":954,\"_526\":955},\"Notebook Core i5\",\"https://www.carrefour.com.br/informatica/notebook/intel-core-i5?initialMap=c,c\u0026initialQuery=informatica/notebook\u0026map=category-1,category-2,processador\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|notebook_core-i5|4\",[],{\"_41\":957,\"_36\":958,\"_526\":959},\"Notebook Core i7\",\"https://www.carrefour.com.br/informatica/notebook/intel-core-i7?initialMap=c,c\u0026initialQuery=informatica/notebook\u0026map=category-1,category-2,processador\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|notebook_core-i7|5\",[],{\"_41\":961,\"_36\":962,\"_526\":963},\"MacBook\",\"https://www.carrefour.com.br/informatica/notebook?map=c,c,b\u0026query=/Informatica/Notebook/Apple\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|notebook_macbook|6\",[],{\"_41\":965,\"_36\":966,\"_526\":967},\"Acer\",\"https://www.carrefour.com.br/informatica/notebook?map=c,c,b\u0026query=/Informatica/Notebook/Acer\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|notebook_acer|7\",[],{\"_41\":969,\"_36\":970,\"_526\":971},\"Ver tudo\",\"https://www.carrefour.com.br/informatica/notebook?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|notebook_ver-tudo|8\",[],\"Notebook\",\"https://www.carrefour.com.br/informatica/notebook?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|notebook|1\",{\"_526\":975,\"_41\":1003,\"_36\":1004},[976,980,984,988,992,996,1000],{\"_41\":977,\"_36\":978,\"_526\":979},\"Impressora 3D\",\"https://www.carrefour.com.br/informatica/impressoras-comerciais/impressora-3d?initialMap=c\u0026initialQuery=informatica\u0026map=category-1,category-2,tipo-de-impressora\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|impressora_3d|2\",[],{\"_41\":981,\"_36\":982,\"_526\":983},\"Impressora Jato de Tinta\",\"https://www.carrefour.com.br/informatica/impressoras-e-multifuncionais/impressora-jato-de-tinta?initialMap=c\u0026initialQuery=informatica\u0026map=category-1,category-2,tipo-de-impressora\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|impressora_jato-de-tinta|3\",[],{\"_41\":985,\"_36\":986,\"_526\":987},\"Impressora Laser\",\"https://www.carrefour.com.br/informatica/impressoras-e-multifuncionais/impressora-laser?initialMap=c\u0026initialQuery=informatica\u0026map=category-1,category-2,tipo-de-impressora\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|impressora_laser|4\",[],{\"_41\":989,\"_36\":990,\"_526\":991},\"Impressora Multifuncional\",\"https://www.carrefour.com.br/informatica/impressoras-e-multifuncionais/impressora-multifuncional?initialMap=c,c\u0026initialQuery=informatica/impressoras-e-multifuncionais\u0026map=category-1,category-2,tipo-de-impressora\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|impressora_multifuncional|5\",[],{\"_41\":993,\"_36\":994,\"_526\":995},\"Impressora Tanque de Tinta\",\"https://www.carrefour.com.br/informatica/impressoras-e-multifuncionais/impressora-tanque-de-tinta?initialMap=c,c\u0026initialQuery=informatica/impressoras-e-multifuncionais\u0026map=category-1,category-2,tipo-de-impressora\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|impressora_tanque-de-tinta|6\",[],{\"_41\":997,\"_36\":998,\"_526\":999},\"Cartucho\",\"https://www.carrefour.com.br/informatica/cartucho?initialMap=c\u0026initialQuery=informatica\u0026map=category-1,category-2\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|impressora_cartucho|7\",[],{\"_41\":969,\"_36\":1001,\"_526\":1002},\"https://www.carrefour.com.br/informatica/impressoras-e-multifuncionais?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|impressora_ver-tudo|8\",[],\"Impressora\",\"https://www.carrefour.com.br/informatica/impressoras-e-multifuncionais?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|impressora|1\",{\"_526\":1006,\"_41\":1034,\"_36\":1035},[1007,1011,1015,1019,1023,1027,1031],{\"_41\":1008,\"_36\":1009,\"_526\":1010},\"Computador All in one\",\"https://www.carrefour.com.br/informatica/computadores/all-in-one?initialMap=c\u0026initialQuery=informatica/computadores\u0026map=category-1,category-2\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|computador_all-in-one|2\",[],{\"_41\":1012,\"_36\":1013,\"_526\":1014},\"Computador Desktop\",\"https://www.carrefour.com.br/informatica/computadores/desktop?initialMap=c\u0026initialQuery=informatica/computadores\u0026map=category-1,category-2\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|computador_desktop|3\",[],{\"_41\":1016,\"_36\":1017,\"_526\":1018},\"Computador Desktop Gamer\",\"https://www.carrefour.com.br/informatica/computadores/desktop-gamer?initialMap=c\u0026initialQuery=informatica/computadores\u0026map=category-1,category-2\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|computador_desktop-gamer|4\",[],{\"_41\":1020,\"_36\":1021,\"_526\":1022},\"iMac\",\"https://www.carrefour.com.br/informatica/computadores/imac?initialMap=c\u0026initialQuery=informatica/computadores\u0026map=category-1,category-2\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|computador_imac|5\",[],{\"_41\":1024,\"_36\":1025,\"_526\":1026},\"Mini computador\",\"https://www.carrefour.com.br/informatica/computadores/mini?initialMap=c\u0026initialQuery=informatica/computadores\u0026map=category-1,category-2\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|computador_mini|6\",[],{\"_41\":1028,\"_36\":1029,\"_526\":1030},\"Kit computador\",\"https://www.carrefour.com.br/informatica/computadores/kit?initialMap=c\u0026initialQuery=informatica/computadores\u0026map=category-1,category-2\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|computador_kit|7\",[],{\"_41\":969,\"_36\":1032,\"_526\":1033},\"https://www.carrefour.com.br/informatica/computadores?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|computador_ver-tudo|8\",[],\"Computador\",\"https://www.carrefour.com.br/informatica/computadores?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|computador|1\",{\"_526\":1037,\"_41\":1065,\"_36\":1066},[1038,1042,1046,1050,1054,1058,1062],{\"_41\":1039,\"_36\":1040,\"_526\":1041},\"E-reader\",\"https://www.carrefour.com.br/informatica/e-reader?initialMap=c\u0026initialQuery=informatica\u0026map=category-1,category-2\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|tablet-e-ipad_e-reader|2\",[],{\"_41\":1043,\"_36\":1044,\"_526\":1045},\"iPad\",\"https://www.carrefour.com.br/informatica/tablet-e-ipad/ipad?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|tablet-e-ipad_ipad|3\",[],{\"_41\":1047,\"_36\":1048,\"_526\":1049},\"Tablet\",\"https://www.carrefour.com.br/informatica/tablet-e-ipad/tablet?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|tablet-e-ipad_tablet|4\",[],{\"_41\":1051,\"_36\":1052,\"_526\":1053},\"Tablet Samsung\",\"https://www.carrefour.com.br/informatica/tablet-e-ipad?map=c,c,b\u0026query=/Informatica/Tablet-e-Ipad/Samsung\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|tablet-e-ipad_tablet-samsung|5\",[],{\"_41\":1055,\"_36\":1056,\"_526\":1057},\"Tablet Apple\",\"https://www.carrefour.com.br/informatica/tablet-e-ipad?map=c,c,b\u0026query=/Informatica/Tablet-e-Ipad/Apple\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|tablet-e-ipad_tablet-apple|6\",[],{\"_41\":1059,\"_36\":1060,\"_526\":1061},\"Tablet Multilaser\",\"https://www.carrefour.com.br/informatica/tablet-e-ipad?map=c,c,b\u0026query=/Informatica/Tablet-e-Ipad/Multilaser\u0026order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|tablet-e-ipad_tablet-multilaser|7\",[],{\"_41\":969,\"_36\":1063,\"_526\":1064},\"https://www.carrefour.com.br/informatica/tablet-e-ipad?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|tablet-e-ipad_ver-tudo|8\",[],\"Tablet e iPad\",\"https://www.carrefour.com.br/informatica/tablet-e-ipad?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|tablet-e-ipad|1\",{\"_526\":1068,\"_41\":1092,\"_36\":1093},[1069,1073,1077,1081,1085,1089],{\"_41\":1070,\"_36\":1071,\"_526\":1072},\"Monitor\",\"https://www.carrefour.com.br/informatica/acessorios-para-informatica/monitor?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|acessorios_monitor|2\",[],{\"_41\":1074,\"_36\":1075,\"_526\":1076},\"Mouse\",\"https://www.carrefour.com.br/informatica/Acessorios-para-Informatica/Mouse?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|acessorios_mouse|3\",[],{\"_41\":1078,\"_36\":1079,\"_526\":1080},\"Teclado\",\"https://www.carrefour.com.br/informatica/Acessorios-para-Informatica/Teclado?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|acessorios_teclado|4\",[],{\"_41\":1082,\"_36\":1083,\"_526\":1084},\"Fones de Ouvido\",\"https://www.carrefour.com.br/informatica/Acessorios-para-Informatica/Fone-de-Ouvido?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|acessorios_fones-de-ouvido|5\",[],{\"_41\":1086,\"_36\":1087,\"_526\":1088},\"Projetor\",\"https://www.carrefour.com.br/Informatica/Projetor?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|acessorios_projetor|6\",[],{\"_41\":969,\"_36\":1090,\"_526\":1091},\"https://www.carrefour.com.br/informatica/acessorios-para-informatica?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|acessorios_ver-tudo|7\",[],\"Acessórios\",\"https://www.carrefour.com.br/informatica?order=OrderByTopSaleDESC#crfint=hm-tlink|informatica|acessorios|1\",{\"_26\":1095,\"_41\":521,\"_22\":1096},\"1750688760898\",{\"_523\":1097,\"_526\":1099,\"_41\":1247,\"_36\":1098},{\"_36\":1098},\"https://www.carrefour.com.br/automotivo?order=OrderByTopSaleDESC#crfint=hm|header-menu-departamentos|automotivo|5\",[1100,1131,1155,1183,1207,1235],{\"_526\":1101,\"_41\":270,\"_36\":1130},[1102,1106,1110,1114,1118,1122,1126],{\"_41\":1103,\"_36\":1104,\"_526\":1105},\"Pneu Aro 13\",\"https://www.carrefour.com.br/pneus/aro-13?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Pneu Aro 13|2\",[],{\"_41\":1107,\"_36\":1108,\"_526\":1109},\"Pneu Aro 14\",\"https://www.carrefour.com.br/pneus/aro-14?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Pneu Aro 14|3\",[],{\"_41\":1111,\"_36\":1112,\"_526\":1113},\"Pneu Aro 15\",\"https://www.carrefour.com.br/pneus/aro-15?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Pneu Aro 15|4\",[],{\"_41\":1115,\"_36\":1116,\"_526\":1117},\"Pneus Importados\",\"https://www.carrefour.com.br/colecao/16439?map=productClusterIds\u0026order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Pneus%20Importados|5\",[],{\"_41\":1119,\"_36\":1120,\"_526\":1121},\"Pneus Pirelli\",\"https://www.carrefour.com.br/pneus/pirelli?initialMap=c\u0026initialQuery=pneus\u0026map=category-1,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Pneus Pirelli|6\",[],{\"_41\":1123,\"_36\":1124,\"_526\":1125},\"Pneus Michelin\",\"https://www.carrefour.com.br/pneus/michelin?initialMap=c\u0026initialQuery=pneus\u0026map=category-1,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Pneus Michelin|7\",[],{\"_41\":1127,\"_36\":1128,\"_526\":1129},\"Pneus Goodyear\",\"https://www.carrefour.com.br/pneus/goodyear?initialMap=c\u0026initialQuery=pneus\u0026map=category-1,brand\u0026order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Pneus Goodyear|8\",[],\"https://www.carrefour.com.br/pneus?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus|1\",{\"_526\":1132,\"_41\":1153,\"_36\":1154},[1133,1137,1141,1145,1149],{\"_41\":1134,\"_36\":1135,\"_526\":1136},\"Calotas\",\"https://www.carrefour.com.br/automotivo/acessorios-automotivos/adesivos-automotivos?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Calotas|2\",[],{\"_41\":1138,\"_36\":1139,\"_526\":1140},\"Capotas\",\"https://www.carrefour.com.br/automotivo/acessorios-automotivos/emblemas-automotivos?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Capotas|3\",[],{\"_41\":1142,\"_36\":1143,\"_526\":1144},\"Tapetes\",\"https://www.carrefour.com.br/automotivo/acessorios-automotivos/manopla?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Tapetes|4\",[],{\"_41\":1146,\"_36\":1147,\"_526\":1148},\"Frisos e Borrachas\",\"https://www.carrefour.com.br/automotivo/acessorios-automotivos/frisos-e-borrachas?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Frisos e Borrachas|5\",[],{\"_41\":1150,\"_36\":1151,\"_526\":1152},\"Capas e Protetores para Bancos\",\"https://www.carrefour.com.br/automotivo/acessorios-automotivos/capas-e-protetores-para-bancos-veiculares?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Capas e Protetores para Bancos Veiculares|6\",[],\"Acessórios Automotivos\",\"https://www.carrefour.com.br/automotivo/acessorios-automotivos?order=OrderByTopSaleDESC#crfint=hm-tlink||Acessórios Automotivos|1\",{\"_526\":1156,\"_41\":1181,\"_36\":1182},[1157,1161,1165,1169,1173,1177],{\"_41\":1158,\"_36\":1159,\"_526\":1160},\"Ceras Automotivas\",\"https://www.carrefour.com.br/automotivo/limpeza-e-manutencao-automotiva/ceras-automotivas?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Ceras Automotivas|2\",[],{\"_41\":1162,\"_36\":1163,\"_526\":1164},\"Óleos Lubrificantes Automotivos\",\"https://www.carrefour.com.br/automotivo/limpeza-e-manutencao-automotiva/oleos-lubrificantes-automotivos?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Óleos Lubrificantes Automotivos|3\",[],{\"_41\":1166,\"_36\":1167,\"_526\":1168},\"Aditivos Veiculares\",\"https://www.carrefour.com.br/automotivo/limpeza-e-manutencao-automotiva/aditivos-veiculares?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Aditivos Veiculares|4\",[],{\"_41\":1170,\"_36\":1171,\"_526\":1172},\"Silicones Veiculares\",\"https://www.carrefour.com.br/automotivo/limpeza-e-manutencao-automotiva/silicones-veiculares?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Silicones Veiculares|5\",[],{\"_41\":1174,\"_36\":1175,\"_526\":1176},\"Água para Bateria\",\"https://www.carrefour.com.br/automotivo/limpeza-e-manutencao-automotiva/agua-para-bateria?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Água para Bateria|6\",[],{\"_41\":1178,\"_36\":1179,\"_526\":1180},\"Pneu Pretinho\",\"https://www.carrefour.com.br/automotivo/limpeza-e-manutencao-automotiva/solucoes-para-limpeza-automotiva-e-kits?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Pneu Pretinho|7\",[],\"Limpeza e Manutenção\",\"https://www.carrefour.com.br/automotivo/limpeza-e-manutencao-automotiva?order=OrderByTopSaleDESC#crfint=hm-tlink||Limpeza e Manutenção Automotiva|1\",{\"_526\":1184,\"_41\":1205,\"_36\":1206},[1185,1189,1193,1197,1201],{\"_41\":1186,\"_36\":1187,\"_526\":1188},\"Alto-Falantes\",\"https://www.carrefour.com.br/automotivo/som-automotivo/alto-falantes?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Alto-Falantes|2\",[],{\"_41\":1190,\"_36\":1191,\"_526\":1192},\"Central Multimídia\",\"https://www.carrefour.com.br/automotivo/som-automotivo/central-multimidia?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Central Multimídia|3\",[],{\"_41\":1194,\"_36\":1195,\"_526\":1196},\"Subwoofers\",\"https://www.carrefour.com.br/automotivo/som-automotivo/subwoofers?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Subwoofers|4\",[],{\"_41\":1198,\"_36\":1199,\"_526\":1200},\"Módulos\",\"https://www.carrefour.com.br/automotivo/som-automotivo/amplificadores-e-modulos-de-potencia?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Módulos|5\",[],{\"_41\":1202,\"_36\":1203,\"_526\":1204},\"Som MP3\",\"https://www.carrefour.com.br/automotivo/som-automotivo/radio-automotivo?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Som MP3|6\",[],\"Som Automotivo\",\"https://www.carrefour.com.br/automotivo/som-automotivo?order=OrderByTopSaleDESC#crfint=hm-tlink||Som Automotivo|1\",{\"_526\":1208,\"_41\":1233,\"_36\":1234},[1209,1213,1217,1221,1225,1229],{\"_41\":1210,\"_36\":1211,\"_526\":1212},\"Baterias\",\"https://www.carrefour.com.br/automotivo/autopecas/bateria-automotiva?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Baterias|2\",[],{\"_41\":1214,\"_36\":1215,\"_526\":1216},\"Amortecedores\",\"https://www.carrefour.com.br/automotivo/autopecas/amortecedores?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Amortecedores|3\",[],{\"_41\":1218,\"_36\":1219,\"_526\":1220},\"Farol e Lanterna\",\"https://www.carrefour.com.br/automotivo/autopecas/farol-lanterna-e-aplique-defletor?order=OrderByTopSaleDESC#crfint=hm-tlink||Farol e Lanterna|4\",[],{\"_41\":1222,\"_36\":1223,\"_526\":1224},\"Palheta Limpador de Parabrisa\",\"https://www.carrefour.com.br/automotivo/autopecas/palheta-limpador-de-parabrisa?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Palheta Limpador de Parabrisa|5\",[],{\"_41\":1226,\"_36\":1227,\"_526\":1228},\"Filtros de Ar Veiculares\",\"https://www.carrefour.com.br/automotivo/autopecas/filtros-de-ar-veiculares?order=OrderByTopSaleDESC#crfint=hm-tlink||Pneus_Filtros de Ar Veiculares|6\",[],{\"_41\":1230,\"_36\":1231,\"_526\":1232},\"Pastilhas de Freio\",\"https://www.carrefour.com.br/automotivo/autopecas/pastilhas-de-freio?order=OrderByTopSaleDESC#crfint=hm-tlink||Pastilhas de Freio|7\",[],\"Autopeças\",\"https://www.carrefour.com.br/automotivo/autopecas?order=OrderByTopSaleDESC#crfint=hm-tlink||Autopeças|1\",{\"_526\":1236,\"_41\":1245,\"_36\":1246},[1237,1241],{\"_41\":1238,\"_36\":1239,\"_526\":1240},\"Alinhamento e Balanceamento\",\"https://www.carrefour.com.br/servicos/automotivos/assistencia-auto-e-moto\",[],{\"_41\":1242,\"_36\":1243,\"_526\":1244},\"Montagem de Pneus\",\"https://www.carrefour.com.br/servicos/automotivos/montagem-de-pneus\",[],\"Serviços Automotivos\",\"https://www.carrefour.com.br/servicos/automotivos\",\"Automotivo\",{\"_26\":1249,\"_41\":521,\"_22\":1250},\"1750688760899\",{\"_523\":1251,\"_526\":1255,\"_41\":199,\"_36\":1404},{\"_36\":1252,\"_1253\":1254},\"https://www.carrefour.com.br/colecao/14974?map=productClusterIds\u0026order=OrderByTopSaleDESC#crfimt=subhome|shop|menu-depto|parceria-multi_caixas-de-som-pulse_1p_200123|1\",\"image\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/803ff528-b8ab-420f-9618-646b1505b68f___e612245723e38c63b0b3c1581fe88ceb.webp\",[1256,1284,1304,1331,1354,1378],{\"_526\":1257,\"_41\":1282,\"_36\":1283},[1258,1262,1266,1270,1274,1278],{\"_41\":1259,\"_36\":1260,\"_526\":1261},\"Ar Condicionado\",\"https://www.carrefour.com.br/ar-condicionado-e-ventilacao/ar-condicionado#crfint=hm-tlink|eletroportateis|ar-condicionado-e-ventilacao_ar-condicionado|6.6.1\",[],{\"_41\":1263,\"_36\":1264,\"_526\":1265},\"Ventiladores\",\"https://www.carrefour.com.br/ar-condicionado-e-ventilacao/ventilador#crfint=hm-tlink|eletroportateis|ar-condicionado-e-ventilacao_ventiladores|6.6.2\",[],{\"_41\":1267,\"_36\":1268,\"_526\":1269},\"Aquecedores\",\"https://www.carrefour.com.br/ar-condicionado-e-ventilacao/aquecedores-de-ambiente#crfint=hm-tlink|eletroportateis|ar-condicionado-e-ventilacao_aquecedores|6.6.3\",[],{\"_41\":1271,\"_36\":1272,\"_526\":1273},\"Climatizador\",\"https://www.carrefour.com.br/ar-condicionado-e-ventilacao/climatizador#crfint=hm-tlink|eletroportateis|ar-condicionado-e-ventilacao_climatizador|6.6.4\",[],{\"_41\":1275,\"_36\":1276,\"_526\":1277},\"Grill\",\"https://www.carrefour.com.br/eletroportateis/grill#crfint=hm-tlink|eletroportateis|para-cozinhar_grill|6.1.5\",[],{\"_41\":1279,\"_36\":1280,\"_526\":1281},\"Umidificador\",\"https://www.carrefour.com.br/beleza-e-saude/saude/umidificador#crfint=hm-tlink|eletroportateis|ar-condicionado-e-ventilacao_umidificador|6.6.6\",[],\"Climatização\",\"https://www.carrefour.com.br/ar-condicionado-e-ventilacao#crfint=hm-tlink|eletroportateis|ar-condicionado-e-ventilacao|6.6\",{\"_526\":1285,\"_41\":1302,\"_36\":1303},[1286,1290,1294,1298],{\"_41\":1287,\"_36\":1288,\"_526\":1289},\"Robô e Aspirador de Pó\",\"https://www.carrefour.com.br/eletroportateis/robo-e-aspirador-de-po#crfint=hm-tlink|eletroportateis|para-limpar-e-costurar_robo-e-aspirador-de-po|6.2.1\",[],{\"_41\":1291,\"_36\":1292,\"_526\":1293},\"Ferro de Passar\",\"https://www.carrefour.com.br/eletroportateis/ferro-de-passar#crfint=hm-tlink|eletroportateis|para-limpar-e-costurar_ferro-de-passar|6.2.2\",[],{\"_41\":1295,\"_36\":1296,\"_526\":1297},\"Lavadora e Extratora de Tapetes\",\"https://www.carrefour.com.br/eletroportateis/lavadora-e-extratora-de-tapetes-e-carpetes#crfint=hm-tlink|eletroportateis|para-limpar-e-costurar_lavadora-e-extratora-de-tapetes|6.2.3\",[],{\"_41\":1299,\"_36\":1300,\"_526\":1301},\"Máquina de Costura\",\"https://www.carrefour.com.br/eletroportateis/maquina-de-costura#crfint=hm-tlink|eletroportateis|para-limpar-e-costurar_maquina-de-costura|6.2.4\",[],\"Para Limpar e Costurar\",\"https://www.carrefour.com.br/eletroportateis#crfint=hm-tlink|eletroportateis|para-limpar-e-costurar|6.2\",{\"_526\":1305,\"_41\":905,\"_36\":1330},[1306,1310,1314,1318,1322,1326],{\"_41\":1307,\"_36\":1308,\"_526\":1309},\"Britania\",\"https://www.carrefour.com.br/eletroportateis/britania?initialMap=c\u0026initialQuery=eletroportateis\u0026map=category-1,brand#crfint=hm-tlink|eletroportateis|marcas_britania|6.3.6\",[],{\"_41\":1311,\"_36\":1312,\"_526\":1313},\"WAP\",\"https://www.carrefour.com.br/eletroportateis/wap?initialMap=c\u0026initialQuery=eletroportateis\u0026map=category-1,brand#crfint=hm-tlink|eletroportateis|marcas_wap|6.3.7\",[],{\"_41\":1315,\"_36\":1316,\"_526\":1317},\"Oster\",\"https://www.carrefour.com.br/eletroportateis/oster?initialMap=c\u0026initialQuery=eletroportateis\u0026map=category-1,brand#crfint=hm-tlink|eletroportateis|marcas_oster|6.3.8\",[],{\"_41\":1319,\"_36\":1320,\"_526\":1321},\"Electrolux\",\"https://www.carrefour.com.br/eletroportateis/electrolux?initialMap=c\u0026initialQuery=eletroportateis\u0026map=category-1,brand#crfint=hm-tlink|eletroportateis|marcas_electrolux|6.3.9\",[],{\"_41\":1323,\"_36\":1324,\"_526\":1325},\"Consul\",\"https://www.carrefour.com.br/eletroportateis/consul?initialMap=c\u0026initialQuery=eletroportateis\u0026map=category-1,brand#crfint=hm-tlink|eletroportateis|marcas_consul|6.3.10\",[],{\"_41\":1327,\"_36\":1328,\"_526\":1329},\"Cadence\",\"https://www.carrefour.com.br/eletroportateis/cadence?initialMap=c\u0026initialQuery=eletroportateis\u0026map=category-1,brand#crfint=hm-tlink|eletroportateis|marcas_cadence|6.3.11\",[],\"https://www.carrefour.com.br/eletroportateis#crfint=hm-tlink|eletroportateis|marcas|6.3\",{\"_526\":1332,\"_41\":1352,\"_36\":1353},[1333,1336,1340,1344,1348],{\"_41\":826,\"_36\":1334,\"_526\":1335},\"https://www.carrefour.com.br/eletroportateis/bebedouro-e-purificador-de-agua#crfint=hm-tlink|eletroportateis|para-facilitar_bebedouro-e-purificador-de-agua|6.4.1\",[],{\"_41\":1337,\"_36\":1338,\"_526\":1339},\"Abridor de Vinho\",\"https://www.carrefour.com.br/eletroportateis/abridor-de-vinho#crfint=hm-tlink|eletroportateis|para-facilitar_abridor-de-vinho|6.4.2\",[],{\"_41\":1341,\"_36\":1342,\"_526\":1343},\"Espremedor\",\"https://www.carrefour.com.br/eletroportateis/centrifuga-e-espremedores#crfint=hm-tlink|eletroportateis|para-facilitar_espremedor|6.4.3\",[],{\"_41\":1345,\"_36\":1346,\"_526\":1347},\"Pipoqueira\",\"https://www.carrefour.com.br/eletroportateis/pipoqueira#crfint=hm-tlink|eletroportateis|para-facilitar_pipoqueira|6.4.4\",[],{\"_41\":1349,\"_36\":1350,\"_526\":1351},\"Serviço de Instalação\",\"https://www.carrefour.com.br/servicos/instalacoes-e-manutencoes/ar-condicionado-e-higienizacao/refrigerador-e-purificador?initialMap=c,c\u0026initialQuery=servicos/instalacoes-e-manutencoes\u0026map=category-1,category-2,category-3,category-3\",[],\"Para Facilitar\",\"https://www.carrefour.com.br/eletroportateis#crfint=hm-tlink|eletroportateis|para-facilitar|6.4\",{\"_526\":1355,\"_41\":1376,\"_36\":1377},[1356,1360,1364,1368,1372],{\"_41\":1357,\"_36\":1358,\"_526\":1359},\"Cafeteira\",\"https://www.carrefour.com.br/eletroportateis/cafeteira#crfint=hm-tlink|eletroportateis|para-seu-cafe-da-manha_cafeteira|6.5.1\",[],{\"_41\":1361,\"_36\":1362,\"_526\":1363},\"Sanduicheira\",\"https://www.carrefour.com.br/eletroportateis/sanduicheira#crfint=hm-tlink|eletroportateis|para-seu-cafe-da-manha_sanduicheira|6.5.2\",[],{\"_41\":1365,\"_36\":1366,\"_526\":1367},\"Torradeira\",\"https://www.carrefour.com.br/eletroportateis/torradeira#crfint=hm-tlink|eletroportateis|para-seu-cafe-da-manha_torradeira|6.5.3\",[],{\"_41\":1369,\"_36\":1370,\"_526\":1371},\"Máquina de Waffle\",\"https://www.carrefour.com.br/eletroportateis/maquina-de-waffle#crfint=hm-tlink|eletroportateis|para-seu-cafe-da-manha_maquina-de-waffle|6.5.4\",[],{\"_41\":1373,\"_36\":1374,\"_526\":1375},\"Moedor\",\"https://www.carrefour.com.br/eletroportateis/moedor#crfint=hm-tlink|eletroportateis|para-seu-cafe-da-manha_moedor|6.5.5\",[],\"Para seu Café da Manhã\",\"https://www.carrefour.com.br/eletroportateis#crfint=hm-tlink|eletroportateis|para-seu-cafe-da-manha|6.5\",{\"_526\":1379,\"_41\":1402,\"_36\":1403},[1380,1384,1388,1392,1396,1398],{\"_41\":1381,\"_36\":1382,\"_526\":1383},\"Fritadeiras\",\"https://www.carrefour.com.br/eletroportateis/fritadeira-eletrica#crfint=hm-tlink|eletroportateis|para-cozinhar_fritadeiras|6.1.1\",[],{\"_41\":1385,\"_36\":1386,\"_526\":1387},\"Mixer\",\"https://www.carrefour.com.br/eletroportateis/mixer#crfint=hm-tlink|eletroportateis|para-cozinhar_mixer|6.1.2\",[],{\"_41\":1389,\"_36\":1390,\"_526\":1391},\"Liquidificador\",\"https://www.carrefour.com.br/eletroportateis/liquidificador#crfint=hm-tlink|eletroportateis|para-cozinhar_liquidificador|6.1.3\",[],{\"_41\":1393,\"_36\":1394,\"_526\":1395},\"Batedeira\",\"https://www.carrefour.com.br/eletroportateis/batedeira#crfint=hm-tlink|eletroportateis|para-cozinhar_batedeira|6.1.4\",[],{\"_41\":1275,\"_36\":1276,\"_526\":1397},[],{\"_41\":1399,\"_36\":1400,\"_526\":1401},\"Panela Elétrica\",\"https://www.carrefour.com.br/eletroportateis/panelas-eletricas#crfint=hm-tlink|eletroportateis|para-cozinhar_panela-eletrica|6.1.6\",[],\"Para Cozinhar\",\"https://www.carrefour.com.br/eletroportateis#crfint=hm-tlink|eletroportateis|para-cozinhar|6.1\",\"https://www.carrefour.com.br/eletroportateis#crfint=hm|header-menu-departamentos|eletroportateis|6\",{\"_26\":1406,\"_41\":521,\"_22\":1407},\"1750688760900\",{\"_523\":1408,\"_526\":1410,\"_41\":1542,\"_36\":1409},{\"_36\":1409},\"https://www.carrefour.com.br/pet-care#crfint=hm-tlink|todos-departamentos|1|pet-shop|11\",[1411,1415,1419,1423,1427,1451,1478,1510,1530],{\"_526\":1412,\"_41\":1413,\"_36\":1414},[],\"Ração Seca para Cachorros\",\"https://www.carrefour.com.br/pet-care/racoes/cachorro/seca?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-3,animal-indicado,tipo-de-racao#crfint=hm-tlink|mundo-pet|alimentacao_racao-seca-para-cachorros|11.1.1\",{\"_526\":1416,\"_41\":1417,\"_36\":1418},[],\"Ração Úmida para Cachorros\",\"https://www.carrefour.com.br/pet-care/racoes/cachorro/umida?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-3,animal-indicado,tipo-de-racao#crfint=hm-tlink|mundo-pet|alimentacao_racao-umida-para-cachorros|11.1.2\",{\"_526\":1420,\"_41\":1421,\"_36\":1422},[],\"Ração Seca para Gatos\",\"https://www.carrefour.com.br/pet-care/alimentos-pet/racoes/gato/seca?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado,tipo-de-racao#crfint=hm-tlink|mundo-pet|alimentacao_racao-seca-para-gatos|11.1.3\",{\"_526\":1424,\"_41\":1425,\"_36\":1426},[],\"Ração Úmida para Gatos\",\"https://www.carrefour.com.br/pet-care/alimentos-pet/racoes/gato/umida?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado,tipo-de-racao#crfint=hm-tlink|mundo-pet|alimentacao_racao-umida-para-gatos|11.1.4\",{\"_526\":1428,\"_41\":1449,\"_36\":1450},[1429,1433,1437,1441,1445],{\"_41\":1430,\"_36\":1431,\"_526\":1432},\"Biscoitos para Cachorros\",\"https://www.carrefour.com.br/pet-care/alimentos-pet/bifinhos-biscoitos-e-petiscos/biscoitos/cachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,tipo-de-produto,animal-indicado#crfint=hm-tlink|mundo-pet|petiscos-_biscoitos-para-cachorros|11.2.1\",[],{\"_41\":1434,\"_36\":1435,\"_526\":1436},\"Bifinhos para Cachorros\",\"https://www.carrefour.com.br/pet-care/alimentos-pet/bifinhos-biscoitos-e-petiscos/bifinhos/cachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,tipo-de-produto,animal-indicado#crfint=hm-tlink|mundo-pet|petiscos-_bifinhos-para-cachorros|11.2.2\",[],{\"_41\":1438,\"_36\":1439,\"_526\":1440},\"Ossinhos para Cachorros\",\"https://www.carrefour.com.br/pet-care/alimentos-pet/bifinhos-biscoitos-e-petiscos/ossinhocachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,tipo-de-produto,animal-indicado#crfint=hm-tlink|mundo-pet|petiscos-_ossinhos-para-cachorros|11.2.3\",[],{\"_41\":1442,\"_36\":1443,\"_526\":1444},\"Petiscos para Cachorros\",\"https://www.carrefour.com.br/pet-care/alimentos-pet/bifinhos-biscoitos-e-petiscos/cachorro/petiscos?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado,tipo-de-produto#crfint=hm-tlink|mundo-pet|petiscos-_petiscos-para-cachorros|11.2.4\",[],{\"_41\":1446,\"_36\":1447,\"_526\":1448},\"Petiscos para Gatos\",\"https://www.carrefour.com.br/pet-care/alimentos-pet/bifinhos-biscoitos-e-petiscos/gato/petiscos?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado,tipo-de-produto#crfint=hm-tlink|mundo-pet|petiscos-_petiscos-para-gatos|11.2.5\",[],\"Petiscos\",\"https://www.carrefour.com.br/pet-care/alimentos-pet/bifinhos-biscoitos-e-petiscos/cachorro/gato?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado,animal-indicado#crfint=hm-tlink|mundo-pet|petiscos-|11.2\",{\"_526\":1452,\"_41\":1476,\"_36\":1477},[1453,1457,1461,1464,1468,1472],{\"_41\":1454,\"_36\":1455,\"_526\":1456},\"Brinquedos\",\"https://www.carrefour.com.br/pet-care/acessorios-pet/brinquedos-para-pets?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-pet|acessorios-e-saude-pet_brinquedos|11.3.1\",[],{\"_41\":1458,\"_36\":1459,\"_526\":1460},\"Comedouro e Bebedouro\",\"https://www.carrefour.com.br/pet-care/alimentos-pet/comedouros-e-bebedouros?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-pet|acessorios-e-saude-pet_comedouro-e-bebedouro-|11.3.2\",[],{\"_41\":1462,\"_36\":1459,\"_526\":1463},\"Casas \u0026 Camas\",[],{\"_41\":1465,\"_36\":1466,\"_526\":1467},\"Coleiras, Guias \u0026 Peitorais\",\"https://www.carrefour.com.br/pet-care/adestramento-pet/coleiras-enforcadores-guias-e-peitorais-para-pets?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-pet|acessorios-e-saude-pet_coleiras--guias-\u0026-peitorais|11.3.4\",[],{\"_41\":1469,\"_36\":1470,\"_526\":1471},\"Antipulgas \u0026 Carrapatos\",\"https://www.carrefour.com.br/pet-care/saude-pet/antipulgas-e-carrapatos?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-pet|acessorios-e-saude-pet_antipulgas-\u0026-carrapatos|11.3.5\",[],{\"_41\":1473,\"_36\":1474,\"_526\":1475},\"Assistência Pet\",\"https://www.carrefour.com.br/pet/p\",[],\"Acessórios e Saúde Pet\",\"https://www.carrefour.com.br/pet-care/acessorios-pet?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2#crfint=hm-tlink|mundo-pet|acessorios-e-saude-pet|11.3\",{\"_526\":1479,\"_41\":1508,\"_36\":1509},[1480,1484,1488,1492,1496,1500,1504],{\"_41\":1481,\"_36\":1482,\"_526\":1483},\"Tapete higiênico\",\"https://www.carrefour.com.br/pet-care/higiene-e-beleza-pet/tapetes-higienicos/cachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-cachorros_tapete-higienico|11.4.1\",[],{\"_41\":1485,\"_36\":1486,\"_526\":1487},\"Eliminador de odores\",\"https://www.carrefour.com.br/pet-care/acessorios-pet/aditivo-antiodor-para-bandeja-de-pets/cachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-cachorros_eliminador-de-odores|11.4.2\",[],{\"_41\":1489,\"_36\":1490,\"_526\":1491},\"Shampoo\",\"https://www.carrefour.com.br/pet-care/higiene-e-beleza-pet/shampoo-para-pet/cachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-cachorros_shampoo|11.4.3\",[],{\"_41\":1493,\"_36\":1494,\"_526\":1495},\"Condicionador\",\"https://www.carrefour.com.br/pet-care/higiene-e-beleza-pet/condicionador-para-pet/cachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-cachorros_condicionador-|11.4.4\",[],{\"_41\":1497,\"_36\":1498,\"_526\":1499},\"Sabonete\",\"https://www.carrefour.com.br/pet-care/higiene-e-beleza-pet/sabonete-para-pet/cachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-cachorros_sabonete|11.4.5\",[],{\"_41\":1501,\"_36\":1502,\"_526\":1503},\"Perfume e Colônia\",\"https://www.carrefour.com.br/pet-care/higiene-e-beleza-pet/higienizadores-de-pelos-colonias-e-perfumes-para-pet/higienizadores-de-pelos-colonias-e-perfumes-para-pet/cachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-cachorros_perfume-e-colonia|11.4.6\",[],{\"_41\":1505,\"_36\":1506,\"_526\":1507},\"Educadores\",\"https://www.carrefour.com.br/pet-care/adestramento-pet/educadores-para-pet/educadores-para-pet/cachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-cachorros_educadores|11.4.7\",[],\"Higiene e Limpeza para Cachorros\",\"https://www.carrefour.com.br/pet-care/higiene-e-beleza-pet/cachorro?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-cachorros|11.4\",{\"_526\":1511,\"_41\":1528,\"_36\":1529},[1512,1516,1519,1522,1525],{\"_41\":1513,\"_36\":1514,\"_526\":1515},\"Areia higiênica\",\"https://www.carrefour.com.br/pet-care/acessorios-pet/areias-e-granulados-para-gatos?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-gatos_areia-higienica|11.5.1\",[],{\"_41\":1485,\"_36\":1517,\"_526\":1518},\"https://www.carrefour.com.br/pet-care/acessorios-pet/aditivo-antiodor-para-bandeja-de-pets/gato?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-gatos_eliminador-de-odores|11.5.2\",[],{\"_41\":1489,\"_36\":1520,\"_526\":1521},\"https://www.carrefour.com.br/pet-care/higiene-e-beleza-pet/shampoo-para-pet/gato?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-gatos_shampoo|11.5.3\",[],{\"_41\":1493,\"_36\":1523,\"_526\":1524},\"https://www.carrefour.com.br/pet-care/higiene-e-beleza-pet/condicionador-para-pet/gato?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-gatos_condicionador|11.5.4\",[],{\"_41\":1501,\"_36\":1526,\"_526\":1527},\"https://www.carrefour.com.br/pet-care/higiene-e-beleza-pet/higienizadores-de-pelos-colonias-e-perfumes-para-pet/gato?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,category-3,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-gatos_perfume-e-colonia|11.5.5\",[],\"Higiene e Limpeza para Gatos\",\"https://www.carrefour.com.br/pet-care/higiene-e-beleza-pet/gato?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,category-2,animal-indicado#crfint=hm-tlink|mundo-pet|higiene-e-limpeza-para-gatos|11.5\",{\"_526\":1531,\"_41\":1540,\"_36\":1541},[1532,1536],{\"_41\":1533,\"_36\":1534,\"_526\":1535},\"Peixe\",\"https://www.carrefour.com.br/pet-care/peixes?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,animal-indicado#crfint=hm-tlink|mundo-pet|outros-pets_peixe|11.6.1\",[],{\"_41\":1537,\"_36\":1538,\"_526\":1539},\"Pássaros\",\"https://www.carrefour.com.br/pet-care/passaros?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,animal-indicado#crfint=hm-tlink|mundo-pet|outros-pets_passaros|11.6.2\",[],\"Outros pets\",\"https://www.carrefour.com.br/pet-care/aves/passaros/peixes?initialMap=c\u0026initialQuery=pet-care\u0026map=category-1,animal-indicado,animal-indicado,animal-indicado#crfint=hm-tlink|mundo-pet|outros-pets|11.6\",\"Mundo Pet\",{\"_26\":1544,\"_41\":521,\"_22\":1545},\"1750688760901\",{\"_523\":1546,\"_526\":1548,\"_41\":1664,\"_36\":1547},{\"_36\":1547},\"https://www.carrefour.com.br/cama-mesa-e-banho#crfint=hm|header-menu-departamentos|mundo-casa|1\",[1549,1577,1592,1607,1626,1645],{\"_526\":1550,\"_41\":1575,\"_36\":1576},[1551,1555,1559,1563,1567,1571],{\"_41\":1552,\"_36\":1553,\"_526\":1554},\"Colchas e Cobreleitos\",\"https://www.carrefour.com.br/cama-mesa-e-banho/cama/colchas-e-cobreleitos#crfint=hm-tlink|mundo-casa|cama_colchas-e-cobreleitos|2\",[],{\"_41\":1556,\"_36\":1557,\"_526\":1558},\"Edredons\",\"https://www.carrefour.com.br/cama-mesa-e-banho/edredom?initialMap=c\u0026initialQuery=cama-mesa-e-banho\u0026map=category-1,category-3#crfint=hm-tlink|mundo-casa|cama_edredons|3\",[],{\"_41\":1560,\"_36\":1561,\"_526\":1562},\"Jogos de Cama\",\"https://www.carrefour.com.br/cama-mesa-e-banho/cama/jogos-de-cama#crfint=hm-tlink|mundo-casa|cama_jogos-de-cama|4\",[],{\"_41\":1564,\"_36\":1565,\"_526\":1566},\"Lençol Avulso\",\"https://www.carrefour.com.br/cama-mesa-e-banho/lencol-avulso?initialMap=c\u0026initialQuery=cama-mesa-e-banho\u0026map=category-1,category-3#crfint=hm-tlink|mundo-casa|cama_lencol-avulso|5\",[],{\"_41\":1568,\"_36\":1569,\"_526\":1570},\"Protetor de Colchão\",\"https://www.carrefour.com.br/cama-mesa-e-banho/cama/protetor-de-colchao#crfint=hm-tlink|mundo-casa|cama_protetor-de-colchao|6\",[],{\"_41\":1572,\"_36\":1573,\"_526\":1574},\"Travesseiros\",\"https://www.carrefour.com.br/cama-mesa-e-banho/travesseiro?initialMap=c\u0026initialQuery=cama-mesa-e-banho\u0026map=category-1,category-3#crfint=hm-tlink|mundo-casa|cama_travesseiros|7\",[],\"Quarto\",\"/cama-mesa-e-banho/cama#crfint=hm-tlink|mundo-casa|cama|1\",{\"_526\":1578,\"_41\":1591},[1579,1583,1587],{\"_41\":1580,\"_36\":1581,\"_526\":1582},\"Jogo de Banho\",\"https://www.carrefour.com.br/cama-mesa-e-banho/banho/jogo-de-toalhas#crfint=hm-tlink|mundo-casa|banho_jogo-de-banho|2\",[],{\"_41\":1584,\"_36\":1585,\"_526\":1586},\"Roupão de Banho\",\"https://www.carrefour.com.br/cama-mesa-e-banho/banho/roup%C3%A3o-de-banho#crfint=hm-tlink|mundo-casa|banho_roupao|3\",[],{\"_41\":1588,\"_36\":1589,\"_526\":1590},\"Toalhas de Banho\",\"https://www.carrefour.com.br/cama-mesa-e-banho/banho/toalhas-de-banho#crfint=hm-tlink|mundo-casa|banho_toalhas-de-banho|4\",[],\"Banheiro\",{\"_526\":1593,\"_41\":1606},[1594,1598,1602],{\"_41\":1595,\"_36\":1596,\"_526\":1597},\"Guardanapos\",\"https://www.carrefour.com.br/cama-mesa-e-banho/mesa/guardanapos-de-tecido#crfint=hm-tlink|mundo-casa|cozinha_guardanapos|2\",[],{\"_41\":1599,\"_36\":1600,\"_526\":1601},\"Pano de Copa\",\"https://www.carrefour.com.br/cama-mesa-e-banho/mesa/panos-de-prato#crfint=hm-tlink|mundo-casa|cozinha_pano-de-copa|3\",[],{\"_41\":1603,\"_36\":1604,\"_526\":1605},\"Toalhas de Mesa\",\"https://www.carrefour.com.br/cama-mesa-e-banho/mesa/toalha-e-caminho-de-mesa#crfint=hm-tlink|mundo-casa|cozinha_toalhas-de-mesa|4\",[],\"Cozinha\",{\"_526\":1608,\"_41\":1625},[1609,1613,1617,1621],{\"_41\":1610,\"_36\":1611,\"_526\":1612},\"Escrivaninha\",\"https://www.carrefour.com.br/moveis/escritorio/escrivaninha#crfint=hm-tlink|mundo-casa|escritorio_escrivaninha|2\",[],{\"_41\":1614,\"_36\":1615,\"_526\":1616},\"Cadeira de Escritório\",\"https://www.carrefour.com.br/moveis/escritorio/cadeira-de-escritorio#crfint=hm-tlink|mundo-casa|escritorio_cadeira-de-escritorio|3\",[],{\"_41\":1618,\"_36\":1619,\"_526\":1620},\"Material de Escritório\",\"https://www.carrefour.com.br/papelaria/material-de-escritorio#crfint=hm-tlink|mundo-casa|escritorio_material-de-escritorio|4\",[],{\"_41\":1622,\"_36\":1623,\"_526\":1624},\"Móveis Diversos\",\"https://www.carrefour.com.br/moveis/moveis-diversos#crfint=hm-tlink|mundo-casa|escritorio_moveis-diversos|5\",[],\"Escritório\",{\"_526\":1627,\"_41\":1644},[1628,1632,1636,1640],{\"_41\":1629,\"_36\":1630,\"_526\":1631},\"Plantas\",\"https://www.carrefour.com.br/jardim-e-varanda/plantas#crfint=hm-tlink|mundo-casa|jardim_plantas|2\",[],{\"_41\":1633,\"_36\":1634,\"_526\":1635},\"Flores\",\"https://www.carrefour.com.br/jardim-e-varanda/flores#crfint=hm-tlink|mundo-casa|jardim_flores|3\",[],{\"_41\":1637,\"_36\":1638,\"_526\":1639},\"Limpeza de Jardim\",\"https://www.carrefour.com.br/jardim-e-varanda/limpeza-de-jardim#crfint=hm-tlink|mundo-casa|jardim_limpeza-de-jardim|4\",[],{\"_41\":1641,\"_36\":1642,\"_526\":1643},\"Acessórios para Jardim\",\"https://www.carrefour.com.br/jardim-e-varanda/acessorios-para-jardim#crfint=hm-tlink|mundo-casa|jardim_acessorios-para-jardim|5\",[],\"Jardim\",{\"_526\":1646,\"_41\":1663},[1647,1651,1655,1659],{\"_41\":1648,\"_36\":1649,\"_526\":1650},\"Limpeza de Banheiro\",\"https://www.carrefour.com.br/lavanderia/limpeza-de-banheiro#crfint=hm-tlink|mundo-casa|lavanderia_limpeza-de-banheiro|1\",[],{\"_41\":1652,\"_36\":1653,\"_526\":1654},\"Limpeza de Cozinha\",\"https://www.carrefour.com.br/lavanderia/limpeza-de-cozinha#crfint=hm-tlink|mundo-casa|lavanderia_limpeza-de-cozinha|2\",[],{\"_41\":1656,\"_36\":1657,\"_526\":1658},\"Limpeza de Roupas\",\"https://www.carrefour.com.br/lavanderia/limpeza-de-roupas#crfint=hm-tlink|mundo-casa|lavanderia_limpeza-de-roupas|3\",[],{\"_41\":1660,\"_36\":1661,\"_526\":1662},\"Limpeza Geral\",\"https://www.carrefour.com.br/lavanderia/limpeza-geral#crfint=hm-tlink|mundo-casa|lavanderia_limpeza-geral|4\",[],\"Lavanderia\",\"Mundo Casa\",{\"_26\":1666,\"_41\":521,\"_22\":1667},\"1750688760902\",{\"_523\":1668,\"_526\":1671,\"_41\":223,\"_36\":1669},{\"_36\":1669,\"_1253\":1670},\"https://www.carrefour.com.br/audio#crfint=hm|header-menu-departamentos|audio|9\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/248c5ed8-89fd-44ae-aae8-6edea4e5328b___a6d2dee959976d38ec4290f9a7e88a8e.webp\",[1672,1701,1727,1754,1778],{\"_526\":1673,\"_41\":1700},[1674,1677,1681,1685,1689,1693,1696],{\"_41\":551,\"_36\":1675,\"_526\":1676},\"https://www.carrefour.com.br/audio/lg?map=b#crfint=hm-tlink|áudio|principais marcas_lg|17\",[],{\"_41\":1678,\"_36\":1679,\"_526\":1680},\"JBL\",\"https://www.carrefour.com.br/audio/jbl?map=b#crfint=hm-tlink|áudio|principais marcas_jbl|16\",[],{\"_41\":1682,\"_36\":1683,\"_526\":1684},\"Mondial\",\"https://www.carrefour.com.br/audio/mondial?map=b#crfint=hm-tlink|áudio|principais marcas_mondial|18\",[],{\"_41\":1686,\"_36\":1687,\"_526\":1688},\"Philips\",\"https://www.carrefour.com.br/audio/philips?map=b#crfint=hm-tlink|áudio|principais marcas_philips|19\",[],{\"_41\":1690,\"_36\":1691,\"_526\":1692},\"TRC\",\"https://www.carrefour.com.br/audio/trc?map=b#crfint=hm-tlink|áudio|principais marcas_trc|20\",[],{\"_41\":894,\"_36\":1694,\"_526\":1695},\"https://www.carrefour.com.br/audio/philco?map=b#crfint=hm-tlink|áudio|principais marcas_philco|21\",[],{\"_41\":1697,\"_36\":1698,\"_526\":1699},\"Soundcraft\",\"https://www.carrefour.com.br/audio/soundcraft?map=b#crfint=hm-tlink|áudio|principais marcas_soundcraft|22\",[],\"Principais Marcas\",{\"_526\":1702,\"_41\":1726},[1703,1707,1711,1715,1719,1723],{\"_41\":1704,\"_36\":1705,\"_526\":1706},\"Instrumentos de Corda\",\"https://www.carrefour.com.br/instrumentos-musicais/instrumentos-de-corda#crfint=hm-tlink|áudio|instrumentos músicais_instrumentos de corda|9\",[],{\"_41\":1708,\"_36\":1709,\"_526\":1710},\"Instrumentos de Percussão\",\"https://www.carrefour.com.br/instrumentos-musicais/instrumentos-de-percussao#crfint=hm-tlink|áudio|instrumentos músicais_instrumentos de percussão|10\",[],{\"_41\":1712,\"_36\":1713,\"_526\":1714},\"Instrumentos de Sopro\",\"https://www.carrefour.com.br/instrumentos-musicais/instrumentos-de-sopro#crfint=hm-tlink|áudio|instrumentos músicais_instrumentos de sopro|11\",[],{\"_41\":1716,\"_36\":1717,\"_526\":1718},\"Instrumentos de Teclas\",\"https://www.carrefour.com.br/instrumentos-musicais/instrumentos-de-teclas#crfint=hm-tlink|áudio|instrumentos músicais_instrumentos de teclas|12\",[],{\"_41\":1720,\"_36\":1721,\"_526\":1722},\"Microfone\",\"https://www.carrefour.com.br/instrumentos-musicais/microfone#crfint=hm-tlink|áudio|instrumentos músicais_microfone|13\",[],{\"_41\":1092,\"_36\":1724,\"_526\":1725},\"https://www.carrefour.com.br/instrumentos-musicais/acessorios-para-instrumentos-musicais#crfint=hm-tlink|áudio|instrumentos músicais_acessórios|14\",[],\"Instrumentos Musicais\",{\"_526\":1728,\"_41\":1753},[1729,1733,1737,1741,1745,1749],{\"_41\":1730,\"_36\":1731,\"_526\":1732},\"Headphone\",\"https://www.carrefour.com.br/informatica/acessorios-para-informatica?fuzzy=0\u0026initialMap=c\u0026initialQuery=informatica\u0026map=ft,tipo-do-fone\u0026operator=and\u0026query=/Fone%20de%20Ouvido/headphone\u0026searchState#crfint=hm-tlink|áudio|fone%20de%20ouvido-headphone|2\",[],{\"_41\":1734,\"_36\":1735,\"_526\":1736},\"Headset\",\"https://www.carrefour.com.br/informatica/acessorios-para-informatica?fuzzy=0\u0026initialMap=c\u0026initialQuery=informatica\u0026map=ft,tipo-do-fone\u0026operator=and\u0026query=/Fone%20de%20Ouvido/headset\u0026searchState#crfint=hm-tlink|áudio|fone%20de%20ouvido_headset|3\",[],{\"_41\":1738,\"_36\":1739,\"_526\":1740},\"Intra-Auriculares\",\"https://www.carrefour.com.br/informatica/acessorios-para-informatica?fuzzy=0\u0026initialMap=c\u0026initialQuery=informatica\u0026map=ft,tipo-do-fone\u0026operator=and\u0026query=/Fone%20de%20Ouvido/intra-auricular\u0026searchState#crfint=hm-tlink|áudio|fone%20de%20ouvido_intra-auriculares|4\",[],{\"_41\":1742,\"_36\":1743,\"_526\":1744},\"Gamer\",\"https://www.carrefour.com.br/informatica/acessorios-para-informatica?fuzzy=0\u0026initialMap=c\u0026initialQuery=informatica\u0026map=ft,tipo-do-fone\u0026operator=and\u0026query=/Fone%20de%20Ouvido/gamer\u0026searchState#crfint=hm-tlink|áudio|fone%20de%20ouvido_gamer|5\",[],{\"_41\":1746,\"_36\":1747,\"_526\":1748},\"Sem Fio\",\"https://www.carrefour.com.br/informatica/acessorios-para-informatica?fuzzy=0\u0026initialMap=c\u0026initialQuery=informatica\u0026map=tipo-do-fone,ft\u0026operator=and\u0026query=/bluetooth/Fone%20de%20Ouvido\u0026searchState#crfint=hm-tlink|áudio|fone%20de%20ouvido|7\",[],{\"_41\":1750,\"_36\":1751,\"_526\":1752},\"Esportivos\",\"https://www.carrefour.com.br/informatica/acessorios-para-informatica?fuzzy=0\u0026initialMap=c\u0026initialQuery=informatica\u0026map=tipo-do-fone,ft\u0026operator=and\u0026query=/esportivo/Fone%20de%20Ouvido\u0026searchState#crfint=hm-tlink|áudio|fone%20de%20ouvido_esportivos|6\",[],\"Fone de ouvido\",{\"_526\":1755,\"_41\":1776,\"_36\":1777},[1756,1760,1764,1768,1772],{\"_41\":1757,\"_36\":1758,\"_526\":1759},\"de 500 W a 1000 W\",\"https://www.carrefour.com.br/audio/caixas-de-som/500-w/600-w/1000-w?initialMap=c\u0026initialQuery=audio\u0026map=category-1,category-3,potencia-rms,potencia-rms,potencia-rms#crfint=hm-tlink|áudio|caixa de som_de 500w a 1000w|26\",[],{\"_41\":1761,\"_36\":1762,\"_526\":1763},\"de 400 W a 500 W\",\"https://www.carrefour.com.br/audio/caixas-de-som/400-w?initialMap=c\u0026initialQuery=audio\u0026map=category-1,category-3,potencia-rms#crfint=hm-tlink|áudio|caixa de som_de 400w a 500w|27\",[],{\"_41\":1765,\"_36\":1766,\"_526\":1767},\"de 300 W a 400 W\",\"https://www.carrefour.com.br/audio/caixas-de-som/300-w/350-w?initialMap=c\u0026initialQuery=audio\u0026map=category-1,category-3,potencia-rms,potencia-rms#crfint=hm-tlink|%C3%A1udio|caixa de som_de 300w a 400w|28\",[],{\"_41\":1769,\"_36\":1770,\"_526\":1771},\"de 100 W a 300 W\",\"https://www.carrefour.com.br/audio/caixas-de-som/100-w/120-w/150-w/200-w/250-w?initialMap=c\u0026initialQuery=audio\u0026map=category-1,category-3,potencia-rms,potencia-rms,potencia-rms,potencia-rms,potencia-rms#crfint=hm-tlink|áudio|caixa de som_de 100w a 300w|31\",[],{\"_41\":1773,\"_36\":1774,\"_526\":1775},\"abaixo de 100 W\",\"https://www.carrefour.com.br/audio/caixas-de-som/10-w/2-8-w/5-w/6-w?initialMap=c\u0026initialQuery=audio\u0026map=category-1,category-3,potencia-rms,potencia-rms,potencia-rms,potencia-rms#crfint=hm-tlink|áudio|caixa de som_abaixo de 100w|31\",[],\"Caixa de Som\",\"https://www.carrefour.com.br/audio/caixa-de-som?initialMap=c\u0026initialQuery=audio\u0026map=category-1,category-2#crfint=hm-tlink|áudio|caixa de som|25\",{\"_526\":1779,\"_41\":1800,\"_36\":1801},[1780,1784,1788,1792,1796],{\"_41\":1781,\"_36\":1782,\"_526\":1783},\"Mesa de Som e Mixer\",\"https://www.carrefour.com.br/audio/audio-profissional/mesas-de-som#crfint=hm-tlink|áudio|áudio profissional e dispositivos_mesa de som e mixer|23\",[],{\"_41\":1785,\"_36\":1786,\"_526\":1787},\"Interface de Áudio\",\"https://www.carrefour.com.br/audio/audio-profissional/modulo-de-interface-de-audio#crfint=hm-tlink|áudio|áudio profissional e dispositivos_interface de áudio|24\",[],{\"_41\":1789,\"_36\":1790,\"_526\":1791},\"Home Theater\",\"https://www.carrefour.com.br/tvs-e-video/home-theater#crfint=hm-tlink|áudio|áudio profissional e dispositivos_hometheater|32\",[],{\"_41\":1793,\"_36\":1794,\"_526\":1795},\"Soundbar\",\"https://www.carrefour.com.br/tvs-e-video/soundbar#crfint=hm-tlink|áudio|áudio profissional e dispositivos_soundbar|33\",[],{\"_41\":1797,\"_36\":1798,\"_526\":1799},\"Receiver\",\"https://www.carrefour.com.br/tvs-e-video/receiver#crfint=hm-tlink|áudio|áudio profissional e dispositivos_receiver|34\",[],\"Áudio Profissional e Dispositivos\",\"https://www.carrefour.com.br/audio/audio-profissional#crfint=hm-tlink|áudio|áudio profissional e dispositivos|22\",{\"_26\":1803,\"_41\":521,\"_22\":1804},\"1750688760903\",{\"_523\":1805,\"_526\":1807,\"_41\":1895,\"_36\":1806},{\"_36\":1806},\"https://www.carrefour.com.br/mundo-gamer#crfint=hm-tlink%7Cinformatica%7Cmundo-informatica_mundo-gamer%7C2\",[1808,1836,1852,1878],{\"_526\":1809,\"_41\":1834,\"_36\":1835},[1810,1814,1818,1822,1826,1830],{\"_41\":1811,\"_36\":1812,\"_526\":1813},\"Playstation 5\",\"https://www.carrefour.com.br/consoles-e-games/console-gamer/playstation-5?initialMap=c\u0026initialQuery=consoles-e-games\u0026map=category-1,category-2,plataforma#crfint=hm-tlink|mundo-gamer|console_playstation-5|10.1.1\",[],{\"_41\":1815,\"_36\":1816,\"_526\":1817},\"Playstation 4\",\"https://www.carrefour.com.br/consoles-e-games/console-gamer/playstation-4?initialMap=c\u0026initialQuery=consoles-e-games\u0026map=category-1,category-2,plataforma#crfint=hm-tlink|mundo-gamer|console_playstation-4|10.1.2\",[],{\"_41\":1819,\"_36\":1820,\"_526\":1821},\"Xbox Series X e Series S\",\"https://www.carrefour.com.br/consoles-e-games/console-gamer/xbox-series-x/xbox-series-s?initialMap=c\u0026initialQuery=consoles-e-games\u0026map=category-1,category-2,plataforma,plataforma#crfint=hm-tlink|mundo-gamer|console_xbox-series-x-e-series-s|10.1.3\",[],{\"_41\":1823,\"_36\":1824,\"_526\":1825},\"Nintendo Switch\",\"https://www.carrefour.com.br/consoles-e-games/console-gamer/nintendo-switch?initialMap=c\u0026initialQuery=consoles-e-games\u0026map=category-1,category-2,plataforma#crfint=hm-tlink|mundo-gamer|console_nintendo-switch|10.1.4\",[],{\"_41\":1827,\"_36\":1828,\"_526\":1829},\"Nintendo Switch Oled\",\"https://www.carrefour.com.br/consoles-e-games/console-gamer/nintendo-switch-oled?initialMap=c\u0026initialQuery=consoles-e-games\u0026map=category-1,category-2,plataforma#crfint=hm-tlink|mundo-gamer|console_nintendo-switch-oled|10.1.5\",[],{\"_41\":1831,\"_36\":1832,\"_526\":1833},\"Nintendo Switch Lite\",\"https://www.carrefour.com.br/consoles-e-games/console-gamer/nintendo-switch-lite?initialMap=c\u0026initialQuery=consoles-e-games\u0026map=category-1,category-2,plataforma#crfint=hm-tlink|mundo-gamer|console_nintendo-switch-lite|10.1.6\",[],\"Console\",\"https://www.carrefour.com.br/consoles-e-games/console-gamer#crfint=hm-tlink|mundo-gamer|console|10.1\",{\"_526\":1837,\"_41\":1850,\"_36\":1851},[1838,1842,1846],{\"_41\":1839,\"_36\":1840,\"_526\":1841},\"Para Playstation\",\"https://www.carrefour.com.br/consoles-e-games/games/playstation?initialMap=c\u0026initialQuery=consoles-e-games\u0026map=category-1,category-2,consoles#crfint=hm-tlink|mundo-gamer|jogos_para-playstation|10.2.1\",[],{\"_41\":1843,\"_36\":1844,\"_526\":1845},\"Para Xbox\",\"https://www.carrefour.com.br/consoles-e-games/games/xbox?initialMap=c\u0026initialQuery=consoles-e-games\u0026map=category-1,category-2,consoles#crfint=hm-tlink|mundo-gamer|jogos_para-xbox|10.2.2\",[],{\"_41\":1847,\"_36\":1848,\"_526\":1849},\"Para Nintendo\",\"https://www.carrefour.com.br/consoles-e-games/games/nintendo?initialMap=c\u0026initialQuery=consoles-e-games\u0026map=category-1,category-2,consoles#crfint=hm-tlink|mundo-gamer|jogos_para-nintendo|10.2.3\",[],\"Jogos\",\"https://www.carrefour.com.br/consoles-e-games/games#crfint=hm-tlink|mundo-gamer|jogos|10.2\",{\"_526\":1853,\"_41\":1876,\"_36\":1877},[1854,1858,1862,1865,1869,1873],{\"_41\":1855,\"_36\":1856,\"_526\":1857},\"Pc Gamer\",\"https://www.carrefour.com.br/informatica/computador/pc-gamer?initialMap=c,c\u0026initialQuery=informatica/computador\u0026map=category-1,category-2,tipo-de-computador#crfint=hm-tlink|mundo-gamer|pc_pc-gamer|10.3.1\",[],{\"_41\":1859,\"_36\":1860,\"_526\":1861},\"Notebook Gamer\",\"https://www.carrefour.com.br/informatica/notebook/gamer?initialMap=c\u0026initialQuery=informatica\u0026map=category-1,category-2,tipo-de-notebook#crfint=hm-tlink|mundo-gamer|pc_notebook-gamer|10.3.2\",[],{\"_41\":1070,\"_36\":1863,\"_526\":1864},\"https://www.carrefour.com.br/informatica/acessorios-para-informatica/monitor#crfint=hm-tlink|mundo-gamer|pc_monitor|10.3.3\",[],{\"_41\":1866,\"_36\":1867,\"_526\":1868},\"Placas\",\"https://www.carrefour.com.br/informatica/acessorios-para-informatica/placas-de-video/placas-mae?initialMap=c,c\u0026initialQuery=informatica/acessorios-para-informatica\u0026map=category-1,category-2,category-3,category-3#crfint=hm-tlink|mundo-gamer|pc_placas|10.3.4\",[],{\"_41\":1870,\"_36\":1871,\"_526\":1872},\"Cadeira Gamer\",\"https://www.carrefour.com.br/moveis/quarto/cadeira-gamer?initialMap=c\u0026initialQuery=moveis\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-gamer|pc_cadeira-gamer|10.3.5\",[],{\"_41\":1092,\"_36\":1874,\"_526\":1875},\"https://www.carrefour.com.br/informatica/acessorios-para-informatica#crfint=hm-tlink|mundo-gamer|pc_acessorios|10.3.6\",[],\"Pc\",\"https://www.carrefour.com.br/informatica/computador/pc-gamer?initialMap=c,c\u0026initialQuery=informatica/computador\u0026map=category-1,category-2,tipo-de-computador#crfint=hm-tlink|mundo-gamer|pc|10.3\",{\"_526\":1879,\"_41\":1893,\"_36\":1894},[1880,1883,1886,1889],{\"_41\":1839,\"_36\":1881,\"_526\":1882},\"https://www.carrefour.com.br/consoles-e-games/acessorios-gamer/playstation?initialMap=c\u0026initialQuery=consoles-e-games\u0026map=category-1,category-2,consoles#crfint=hm-tlink|mundo-gamer|acessorios-de-consoles_para-playstation|10.4.1\",[],{\"_41\":1843,\"_36\":1884,\"_526\":1885},\"https://www.carrefour.com.br/consoles-e-games/acessorios-gamer/xbox?initialMap=c,c\u0026initialQuery=consoles-e-games/acessorios-gamer\u0026map=category-1,category-2,consoles#crfint=hm-tlink|mundo-gamer|acessorios-de-consoles_para-xbox|10.4.2\",[],{\"_41\":1847,\"_36\":1887,\"_526\":1888},\"https://www.carrefour.com.br/consoles-e-games/acessorios-gamer/nintendo?initialMap=c,c\u0026initialQuery=consoles-e-games/acessorios-gamer\u0026map=category-1,category-2,consoles#crfint=hm-tlink|mundo-gamer|acessorios-de-consoles_para-nintendo|10.4.3\",[],{\"_41\":1890,\"_36\":1891,\"_526\":1892},\"Cartões Conteúdo\",\"https://www.carrefour.com.br/servicos/cartao-conteudo#crfint=hm-tlink|mundo-gamer|acessorios-de-consoles_cartoes|10.4.4\",[],\"Acessórios de Consoles\",\"https://www.carrefour.com.br/consoles-e-games/acessorios-gamer#crfint=hm-tlink|mundo-gamer|acessorios-de-consoles|10.4\",\"Mundo Gamer\",{\"_26\":1897,\"_41\":521,\"_22\":1898},\"1750688760904\",{\"_523\":1899,\"_526\":1901,\"_41\":2003,\"_36\":1900},{\"_36\":1900},\"https://www.carrefour.com.br/mundo-bebe#crfimt=home|shop|botton|mundo-bebe|4|092023\",[1902,1926,1946,1958,1991],{\"_526\":1903,\"_41\":1924,\"_36\":1925},[1904,1908,1912,1916,1920],{\"_41\":1905,\"_36\":1906,\"_526\":1907},\"Carrinho de Bebê\",\"https://www.carrefour.com.br/bebe-e-infantil/passeio/carrinhos-de-bebe?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-3,category-4#crfint=hm-tlink|mundo-bebe|passeio_carrinho-de-bebe|2\",[],{\"_41\":1909,\"_36\":1910,\"_526\":1911},\"Cadeiras para Auto\",\"https://www.carrefour.com.br/bebe-e-infantil/passeio/cadeiras-para-auto?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-3,category-4#crfint=hm-tlink|mundo-bebe|passeio_cadeiras-para-auto|3\",[],{\"_41\":1913,\"_36\":1914,\"_526\":1915},\"Bebê Conforto\",\"https://www.carrefour.com.br/bebe-e-infantil/passeio/bebe-conforto?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-3,category-4#crfint=hm-tlink|mundo-bebe|passeio_bebe-conforto|4\",[],{\"_41\":1917,\"_36\":1918,\"_526\":1919},\"Berços Portáteis\",\"https://www.carrefour.com.br/bebe-e-infantil/passeio/bercos-portateis?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-3,category-4#crfint=hm-tlink|mundo-bebe|passeio_bercos-portateis|5\",[],{\"_41\":1921,\"_36\":1922,\"_526\":1923},\"Porta-Mamadeira\",\"https://www.carrefour.com.br/bebe-e-infantil/passeio/porta-mamadeira?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-3,category-4#crfint=hm-tlink|mundo-bebe|passeio_porta-mamadeira|6\",[],\"Passeio\",\"https://www.carrefour.com.br/bebe-e-infantil/passeio?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-3#crfint=hm-tlink|mundo-bebe|passeio|1\",{\"_526\":1927,\"_41\":1944,\"_36\":1945},[1928,1932,1936,1940],{\"_41\":1929,\"_36\":1930,\"_526\":1931},\"Babá Eletrônica\",\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/seguranca-do-bebe/baba-eletronica?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3,category-4#crfint=hm-tlink|mundo-bebe|para-mamae_baba-eletronica|8\",[],{\"_41\":1933,\"_36\":1934,\"_526\":1935},\"Absorventes para Seios\",\"https://www.carrefour.com.br/bebe-e-infantil/para-mamae/absorventes-para-seios?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-bebe|para-mamae_absorventes-para-seios|9 \",[],{\"_41\":1937,\"_36\":1938,\"_526\":1939},\"Bomba de Tirar Leite\",\"https://www.carrefour.com.br/bebe-e-infantil/para-mamae/bomba-de-tirar-leite?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-bebe|para-mamae_bomba-de-tirar-leite|10\",[],{\"_41\":1941,\"_36\":1942,\"_526\":1943},\"Malas e Bolsas Maternidade\",\"https://www.carrefour.com.br/malas-e-mochilas/malas/malas-e-bolsas-maternidade?initialMap=c\u0026initialQuery=malas-e-mochilas\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-bebe|para-mamae_malas-e-bolsas-maternidade|11\",[],\"Para Mamãe\",\"https://www.carrefour.com.br/bebe-e-infantil/para-mamae?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2#crfint=hm-tlink|mundo-bebe|para-mamae|7\",{\"_526\":1947,\"_41\":1956,\"_36\":1957},[1948,1952],{\"_41\":1949,\"_36\":1950,\"_526\":1951},\"Composto Lácteo\",\"https://www.carrefour.com.br/bebe-e-infantil/alimentacao-infantil/composto-lacteo?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-bebe|alimentacao_composto-lacteo|23\",[],{\"_41\":1953,\"_36\":1954,\"_526\":1955},\"Fórmula Infantil\",\"https://www.carrefour.com.br/bebe-e-infantil/alimentacao-infantil/formula-infantil?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-bebe|alimentacao_formula-infantil|24\",[],\"Alimentação\",\"https://www.carrefour.com.br/bebe-e-infantil/alimentacao-infantil?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2#crfint=hm-tlink|mundo-bebe|alimentacao_|20\",{\"_526\":1959,\"_41\":1989,\"_36\":1990},[1960,1964,1968,1971,1974,1977,1981,1985],{\"_41\":1961,\"_36\":1962,\"_526\":1963},\"Fraldas\",\"https://www.carrefour.com.br/bebe-e-infantil/fraldas?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-3#crfint=hm-tlink|mundo-bebe|higiene-e-cuidado_fraldas|12\",[],{\"_41\":1965,\"_36\":1966,\"_526\":1967},\"Banheiras\",\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/banho/banheiras?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3,category-4#crfint=hm-tlink|mundo-bebe|higiene-e-cuidado_banheiras|13\",[],{\"_41\":1489,\"_36\":1969,\"_526\":1970},\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/banho/shampoo?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3,category-4#crfint=hm-tlink|mundo-bebe|higiene-e-cuidado_shampoo|14\",[],{\"_41\":1493,\"_36\":1972,\"_526\":1973},\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/banho/condicionador?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3,category-4#crfint=hm-tlink|mundo-bebe|higiene-e-cuidado_condicionador|15\",[],{\"_41\":1497,\"_36\":1975,\"_526\":1976},\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/sabonetes?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-bebe|higiene-e-cuidado_sabonetes|16\",[],{\"_41\":1978,\"_36\":1979,\"_526\":1980},\"Loções e Colônias\",\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/locoes-e-colonias?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-bebe|higiene-e-cuidado_locoes-e-colonias|17\",[],{\"_41\":1982,\"_36\":1983,\"_526\":1984},\"Lenço Umedecido\",\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/lenco-umedecido?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-bebe|higiene-e-cuidado_lenco-umedecidos|18\",[],{\"_41\":1986,\"_36\":1987,\"_526\":1988},\"Pomada para Assadura\",\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/pomada-para-assadura?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-bebe|higiene-e-cuidado_lenco-umedecidos|19\",[],\"Higiene e Cuidado\",\"https://www.carrefour.com.br/bebe-e-infantil/higiene-infantil?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-3#crfint=hm-tlink|mundo-bebe|higiene|11\",{\"_526\":1992,\"_41\":2001,\"_36\":2002},[1993,1997],{\"_41\":1994,\"_36\":1995,\"_526\":1996},\"Body\",\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/roupas-para-bebe/body?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3,category-4#crfint=hm-tlink|mundo-bebe|roupas_body|26\",[],{\"_41\":1998,\"_36\":1999,\"_526\":2000},\"Conjuntos\",\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/roupas-para-bebe/conjuntos?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3,category-4#crfint=hm-tlink|mundo-bebe|roupas_conjuntos|27\",[],\"Roupas\",\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/roupas-para-bebe?initialMap=c\u0026initialQuery=bebe-e-infantil\u0026map=category-1,category-2,category-3#crfint=hm-tlink|mundo-bebe|roupas|25\",\"Mundo Bebê\",{\"_26\":2005,\"_41\":521,\"_22\":2006},\"1750688760905\",{\"_523\":2007,\"_526\":2008,\"_41\":2104},{},[2009,2029,2053,2081,2100],{\"_526\":2010,\"_41\":2027,\"_36\":2028},[2011,2015,2019,2023],{\"_41\":2012,\"_36\":2013,\"_526\":2014},\"Creme de Leite\",\"https://mercado.carrefour.com.br/mercearia/doces-e-confeitaria/creme-de-leite\",[],{\"_41\":2016,\"_36\":2017,\"_526\":2018},\"Doces\",\"https://mercado.carrefour.com.br/mercearia/doces-e-confeitaria/doces\",[],{\"_41\":2020,\"_36\":2021,\"_526\":2022},\"Leite Condensado\",\"https://mercado.carrefour.com.br/mercearia/doces-e-confeitaria/leite-condensado\",[],{\"_41\":2024,\"_36\":2025,\"_526\":2026},\"Leite de Coco\",\"https://mercado.carrefour.com.br/mercearia/doces-e-confeitaria/leite-de-Coco\",[],\"Confeitaria\",\"https://mercado.carrefour.com.br/mercearia/doces-e-confeitaria\",{\"_526\":2030,\"_41\":2051,\"_36\":2052},[2031,2035,2039,2043,2047],{\"_41\":2032,\"_36\":2033,\"_526\":2034},\"Balas, Pirulitos e Chicletes\",\"https://mercado.carrefour.com.br/mercearia/guloseimas/balas-pirulitos-e-chicletes\",[],{\"_41\":2036,\"_36\":2037,\"_526\":2038},\"Barras de Cereal\",\"https://mercado.carrefour.com.br/mercearia/guloseimas/barras-de-cereal\",[],{\"_41\":2040,\"_36\":2041,\"_526\":2042},\"Chocolates e Bombons\",\"https://mercado.carrefour.com.br/mercearia/guloseimas/chocolates-e-bombons\",[],{\"_41\":2044,\"_36\":2045,\"_526\":2046},\"Pipocas\",\"https://mercado.carrefour.com.br/mercearia/guloseimas/pipocas\",[],{\"_41\":2048,\"_36\":2049,\"_526\":2050},\"Salgadinhos e Snacks\",\"https://mercado.carrefour.com.br/mercearia/guloseimas/salgadinhos-e-snacks\",[],\"Guloseimas\",\"https://mercado.carrefour.com.br/mercearia/guloseimas\",{\"_526\":2054,\"_41\":2079,\"_36\":2080},[2055,2059,2063,2067,2071,2075],{\"_41\":2056,\"_36\":2057,\"_526\":2058},\"Achocolatados\",\"https://mercado.carrefour.com.br/mercearia/cafes-chas-e-achocolatados/achocolatados\",[],{\"_41\":2060,\"_36\":2061,\"_526\":2062},\"Café com Leite\",\"https://mercado.carrefour.com.br/mercearia/cafes-chas-e-achocolatados/cafe-com-leite\",[],{\"_41\":2064,\"_36\":2065,\"_526\":2066},\"Cafés\",\"https://mercado.carrefour.com.br/mercearia/cafes-chas-e-achocolatados/cafes\",[],{\"_41\":2068,\"_36\":2069,\"_526\":2070},\"Cafés em Cápsulas\",\"https://mercado.carrefour.com.br/mercearia/cafes-chas-e-achocolatados/cafes-em-capsulas\",[],{\"_41\":2072,\"_36\":2073,\"_526\":2074},\"Chás\",\"https://mercado.carrefour.com.br/mercearia/cafes-chas-e-achocolatados/chas\",[],{\"_41\":2076,\"_36\":2077,\"_526\":2078},\"Chás em Cápsulas\",\"https://mercado.carrefour.com.br/mercearia/cafes-chas-e-achocolatados/chas-em-capsulas\",[],\"Cafés, Chás e Achocolatados\",\"https://mercado.carrefour.com.br/mercearia/cafes-chas-e-achocolatados\",{\"_526\":2082,\"_41\":2098,\"_36\":2099},[2083,2087,2090,2094],{\"_41\":2084,\"_36\":2085,\"_526\":2086},\"Arroz\",\"https://mercado.carrefour.com.br/mercearia/alimentos-basicos/arroz\",[],{\"_41\":2064,\"_36\":2088,\"_526\":2089},\"https://mercado.carrefour.com.br/mercearia/alimentos-basicos/cafes\",[],{\"_41\":2091,\"_36\":2092,\"_526\":2093},\"Azeites e Óleos\",\"https://mercado.carrefour.com.br/mercearia/azeite-oleo-e-vinagre\",[],{\"_41\":2095,\"_36\":2096,\"_526\":2097},\"Feijão\",\"https://mercado.carrefour.com.br/mercearia/alimentos-basicos/feijao\",[],\"Alimentos Básicos\",\"https://mercado.carrefour.com.br/mercearia/alimentos-basicos\",{\"_526\":2101,\"_41\":2102,\"_36\":2103},[],\"Nestlé\",\"https://www.carrefour.com.br/nestle\",\"Mercearia\",{\"_26\":2106,\"_41\":521,\"_22\":2107},\"1750688760906\",{\"_523\":2108,\"_526\":2111,\"_41\":2276,\"_36\":2109},{\"_36\":2109,\"_1253\":2110},\"https://www.carrefour.com.br/\",\"https://carrefourbr.vtexassets.com/assets/vtex.file-manager-graphql/images/6785d7cc-e04d-4bbb-b439-e260c2d3e100___52fd56d3f78d25499696f8c659c76550.png\",[2112,2116,2120,2123,2126,2129,2133,2136,2140,2144,2147,2150,2154,2158,2161,2165,2168,2172,2176,2179,2183,2187,2191,2194,2198,2201,2205,2209,2213,2217,2221,2225,2229,2233,2237,2241,2245,2249,2253,2257,2260,2264,2268,2272],{\"_526\":2113,\"_41\":2114,\"_36\":2115},[],\"Acessórios de Informática\",\"https://www.carrefour.com.br/informatica/acessorios-para-informatica#crfint=hm-tlink|todos-departamentos|1|acessorios-para-informatica|1\",{\"_526\":2117,\"_41\":2118,\"_36\":2119},[],\"Ar Condicionado e Ventilação\",\"https://www.carrefour.com.br/ar-condicionado-e-ventilacao#crfint=hm-tlink|todos-departamentos|1|ar-condicionado-e-ventilacao|2\",{\"_526\":2121,\"_41\":223,\"_36\":2122},[],\"https://www.carrefour.com.br/audio#crfint=hm-tlink|todos-departamentos|1|audio|3\",{\"_526\":2124,\"_41\":1247,\"_36\":2125},[],\"https://www.carrefour.com.br/automotivo#crfint=hm-tlink|todos-departamentos|1|automotivo|4\",{\"_526\":2127,\"_41\":215,\"_36\":2128},[],\"https://www.carrefour.com.br/bebe-e-infantil#crfint=hm-tlink|todos-departamentos|1|bebes|5\",{\"_526\":2130,\"_41\":2131,\"_36\":2132},[],\"Bebidas\",\"https://www.carrefour.com.br/bebidas#crfint=hm-tlink|todos-departamentos|1|bebidas|6\",{\"_526\":2134,\"_41\":1454,\"_36\":2135},[],\"https://www.carrefour.com.br/brinquedos#crfint=hm-tlink|todos-departamentos|1|brinquedos|7\",{\"_526\":2137,\"_41\":2138,\"_36\":2139},[],\"Calçados\",\"https://www.carrefour.com.br/calcados#crfint=hm-tlink|todos-departamentos|1|calcados|8\",{\"_526\":2141,\"_41\":2142,\"_36\":2143},[],\"Disney Baby\",\"https://www.carrefour.com.br/disneybaby#crfint=hm-tlink|todos-departamentos|1|disney-baby|17\",{\"_526\":2145,\"_41\":207,\"_36\":2146},[],\"https://www.carrefour.com.br/eletrodomesticos#crfint=hm-tlink|todos-departamentos|1|eletrodomesticos|18\",{\"_526\":2148,\"_41\":199,\"_36\":2149},[],\"https://www.carrefour.com.br/eletroportateis#crfint=hm-tlink|todos-departamentos|1|eletroportateis|19\",{\"_526\":2151,\"_41\":2152,\"_36\":2153},[],\"Esporte e Lazer\",\"https://www.carrefour.com.br/esporte-e-lazer#crfint=hm-tlink|todos-departamentos|1|esporte-e-lazer|20\",{\"_526\":2155,\"_41\":2156,\"_36\":2157},[],\"Filmes, Músicas e Séries\",\"https://www.carrefour.com.br/filmes-musicas-e-series#crfint=hm-tlink|todos-departamentos|1|filmes-musicas-e-series|21\",{\"_526\":2159,\"_41\":1961,\"_36\":2160},[],\"https://www.carrefour.com.br/bebe-e-infantil/mundo-bebe/fraldas#crfint=hm-tlink|todos-departamentos|1|fraldas|22\",{\"_526\":2162,\"_41\":2163,\"_36\":2164},[],\"Higiene e Perfumaria\",\"https://www.carrefour.com.br/higiene-e-perfumaria#crfint=hm-tlink|todos-departamentos|1|higiene-e-beleza|23\",{\"_526\":2166,\"_41\":220,\"_36\":2167},[],\"https://www.carrefour.com.br/informatica#crfint=hm-tlink|todos-departamentos|1|informatica|24\",{\"_526\":2169,\"_41\":2170,\"_36\":2171},[],\"Papelaria\",\"https://www.carrefour.com.br/papelaria#crfint=hm-tlink|todos-departamentos|1|papelaria|33\",{\"_526\":2173,\"_41\":2174,\"_36\":2175},[],\"Pet Shop\",\"https://www.carrefour.com.br/pet-care#crfint=hm-tlink|todos-departamentos|1|pet-shop|34\",{\"_526\":2177,\"_41\":270,\"_36\":2178},[],\"https://www.carrefour.com.br/pneus#crfint=hm-tlink|todos-departamentos|1|pneus|35\",{\"_526\":2180,\"_41\":2181,\"_36\":2182},[],\"Relógios\",\"https://www.carrefour.com.br/relogios#crfint=hm-tlink|todos-departamentos|1|relogios|36\",{\"_526\":2184,\"_41\":2185,\"_36\":2186},[],\"Rodas Veiculares\",\"https://www.carrefour.com.br/rodas-veiculares#crfint=hm-tlink|todos-departamentos|1|rodas-veiculares|37\",{\"_526\":2188,\"_41\":2189,\"_36\":2190},[],\"Saúde e Beleza\",\"https://www.carrefour.com.br/beleza-e-saude#crfint=hm-tlink|todos-departamentos|1|saude-e-beleza|38\",{\"_526\":2192,\"_41\":359,\"_36\":2193},[],\"serviços.php",{\"_526\":2195,\"_41\":2196,\"_36\":2197},[],\"Cuidados Sexuais\",\"https://www.carrefour.com.br/cuidados-sexuais#crfint=hm-tlink|todos-os-departamentos|cuidados-sexuais|10.45\",{\"_526\":2199,\"_41\":211,\"_36\":2200},[],\"https://www.carrefour.com.br/cama-mesa-e-banho#crfint=hm-tlink|todos-departamentos|1|cama-mesa-e-banho|9\",{\"_526\":2202,\"_41\":2203,\"_36\":2204},[],\"Câmeras, Drones e Filmadoras\",\"https://www.carrefour.com.br/cameras-drones-e-filmadoras#crfint=hm-tlink|todos-departamentos|1|cameras-drones-e-filmadoras|10\",{\"_526\":2206,\"_41\":2207,\"_36\":2208},[],\"Casa, Construção e Ferramentas\",\"https://www.carrefour.com.br/casa-construcao-e-ferramentas#crfint=hm-tlink|todos-departamentos|1|casa-construcao-e-ferramentas|11\",{\"_526\":2210,\"_41\":2211,\"_36\":2212},[],\"Celulares e Smartphones\",\"https://www.carrefour.com.br/Celulares-Smartphones-e-Smartwatches#crfint=hm-tlink|todos-departamentos|1|celulares-e-smartphones|12\",{\"_526\":2214,\"_41\":2215,\"_36\":2216},[],\"Consoles e Jogos\",\"https://www.carrefour.com.br/consoles-e-games#crfint=hm-tlink|todos-departamentos|1|consoles-e-games|13\",{\"_526\":2218,\"_41\":2219,\"_36\":2220},[],\"Decoração\",\"https://www.carrefour.com.br/decoracao#crfint=hm-tlink|todos-departamentos|1|decoracao|14\",{\"_526\":2222,\"_41\":2223,\"_36\":2224},[],\"Descartáveis e Utilidades Gerais\",\"https://www.carrefour.com.br/utilidades-domesticas#crfint=hm-tlink|todos-departamentos|1|descartaveis-e-utilidades-gerais|15\",{\"_526\":2226,\"_41\":2227,\"_36\":2228},[],\"Disney\",\"https://www.carrefour.com.br/disney#crfint=hm-tlink|todos-departamentos|1|disney|16\",{\"_526\":2230,\"_41\":2231,\"_36\":2232},[],\"Jardim e Varanda\",\"https://www.carrefour.com.br/jardim-e-varanda#crfint=hm-tlink|todos-departamentos|1|jardim-e-varanda|25\",{\"_526\":2234,\"_41\":2235,\"_36\":2236},[],\"Limpeza e Lavanderia\",\"https://www.carrefour.com.br/limpeza-e-lavanderia#crfint=hm-tlink|todos-departamentos|1|limpeza-e-lavanderia|26\",{\"_526\":2238,\"_41\":2239,\"_36\":2240},[],\"Linha Industrial\",\"https://www.carrefour.com.br/linha-industrial#crfint=hm-tlink|todos-departamentos|1|linha-industrial|27\",{\"_526\":2242,\"_41\":2243,\"_36\":2244},[],\"Livros\",\"https://www.carrefour.com.br/livros#crfint=hm-tlink|todos-departamentos|1|livros|28\",{\"_526\":2246,\"_41\":2247,\"_36\":2248},[],\"Malas e Mochilas\",\"https://www.carrefour.com.br/malas-e-mochilas#crfint=hm-tlink|todos-departamentos|1|malas-e-mochilas|29\",{\"_526\":2250,\"_41\":2251,\"_36\":2252},[],\"Marvel\",\"https://www.carrefour.com.br/marvel#crfint=hm-tlink|todos-departamentos|1|marvel|30\",{\"_526\":2254,\"_41\":2255,\"_36\":2256},[],\"Moda e Acessórios\",\"https://www.carrefour.com.br/moda-e-acessorios#crfint=hm-tlink|todos-departamentos|1|moda-e-acessorios|31\",{\"_526\":2258,\"_41\":265,\"_36\":2259},[],\"https://www.carrefour.com.br/moveis#crfint=hm-tlink|todos-departamentos|1|moveis|32\",{\"_526\":2261,\"_41\":2262,\"_36\":2263},[],\"Suplementos Alimentares\",\"https://www.carrefour.com.br/suplementos-alimentares/d#crfint=hm-tlink|todos-departamentos|1|suplementos-alimentares|41\",{\"_526\":2265,\"_41\":2266,\"_36\":2267},[],\"Telefonia Fixa\",\"https://www.carrefour.com.br/telefonia-fixa#crfint=hm-tlink|todos-departamentos|1|telefonia-fixa|42\",{\"_526\":2269,\"_41\":2270,\"_36\":2271},[],\"TVs e Vídeo\",\"https://www.carrefour.com.br/tvs-e-video#crfint=hm-tlink|todos-departamentos|1|\",{\"_526\":2273,\"_41\":2274,\"_36\":2275},[],\"Utilidades Doméstica\",\"https://www.carrefour.com.br/utilidades-domesticas#crfint=hm-tlink|todos-departamentos|1|utilidades-domesticas|44\",\"Todos os Departamentos\",{\"_2278\":2279},\"hotbar\",{\"_2280\":2281,\"_309\":2283,\"_48\":2313},\"ctaButton\",{\"_36\":2282,\"_48\":102},\"https://aquisicao.carrefoursolucoes.com.br/?utm_source=ecom\u0026utm_medium=home-shopping\u0026utm_campaign=fluxo_aquis_banco\",[2284,2288,2291,2294,2297,2301,2304,2307,2310],{\"_523\":2285,\"_41\":2286,\"_36\":2287},{},\"Ofertas da Semana\",\"https://www.carrefour.com.br/colecao/15129?map=productClusterIds\u0026order=OrderByTopSaleDESC#crfimt=hm-tlink|carrefour|menu|campanha|ofertas-da-semana|1|130123\",{\"_523\":2289,\"_41\":164,\"_36\":2290},{},\"/cupons#crfimt=hm-tlink|carrefour|menu|campanha|cupons_08082025\",{\"_523\":2292,\"_41\":1454,\"_36\":2293},{},\"/wl/mundo-criancas#crfimt=hm-tlink|carrefour|menu|campanha|mundo-crianca|3|220825\",{\"_523\":2295,\"_41\":168,\"_36\":2296},{},\"https://www.carrefour.com.br/retire-na-loja#crfimt=hm-tlink|carrefour|menu|campanha|retire-na-loja|4|31072024\",{\"_523\":2298,\"_41\":2299,\"_36\":2300},{},\"Tv \u0026 Vídeo\",\"https://www.carrefour.com.br/tvs-e-video#crfimt=hm-tlink|carrefour|menu|campanha|tvs-e-video|6|31072024\",{\"_523\":2302,\"_41\":555,\"_36\":2303},{},\"https://www.carrefour.com.br/celulares-smartphones-e-smartwatches/smartphones/#crfimt=hm-tlink|carrefour|menu|campanha|smartphone|6|31072024\",{\"_523\":2305,\"_41\":220,\"_36\":2306},{},\"https://www.carrefour.com.br/informatica/notebook?order=OrderByTopSaleDESC#crfimt=hm-tlink|carrefour|menu|campanha|informatica|7|3172024\",{\"_523\":2308,\"_41\":270,\"_36\":2309},{},\"/wl/pneus-e-auto#crfimt=hm-tlink|carrefour|menu|campanha|pneus|8|190825\",{\"_523\":2311,\"_41\":207,\"_36\":2312},{},\"https://www.carrefour.com.br/eletrodomesticos#crfimt=hm-tlink|carrefour|menu|campanha|midea|9|16082024\",\"Departamentos\",\"routes/_index\",{\"_2316\":2317,\"_2319\":2320},\"headerBanner\",{\"_22\":2318,\"_26\":40,\"_41\":42},{\"_32\":33,\"_34\":35,\"_36\":37,\"_38\":39},\"cmsSections\",[2317,2321,2323,2337,2344,2346,2348,2351,2353,2372,2381,2392,2394],{\"_22\":2322,\"_26\":52,\"_41\":53},{\"_45\":46,\"_47\":46,\"_48\":49,\"_50\":51},{\"_22\":2324,\"_26\":103,\"_41\":104},{\"_56\":2325},[2326,2327,2328,2329,2330,2331,2332,2333,2334,2335,2336],{\"_32\":59,\"_38\":60,\"_36\":61},{\"_32\":63,\"_38\":64,\"_36\":65},{\"_32\":67,\"_38\":68,\"_36\":69},{\"_32\":71,\"_38\":72,\"_36\":73},{\"_36\":75,\"_32\":76,\"_38\":77},{\"_32\":79,\"_38\":80,\"_36\":81},{\"_32\":83,\"_36\":84,\"_38\":85},{\"_32\":87,\"_38\":88,\"_36\":89},{\"_32\":91,\"_36\":92,\"_38\":93},{\"_32\":95,\"_38\":96,\"_36\":97},{\"_38\":99,\"_32\":100,\"_36\":101,\"_34\":102},{\"_22\":2338,\"_26\":122,\"_41\":123},{\"_107\":2339},[2340,2341,2342,2343],{\"_36\":110,\"_111\":112},{\"_36\":114,\"_111\":115},{\"_36\":117,\"_111\":118},{\"_36\":120,\"_111\":121},{\"_22\":2345,\"_26\":128,\"_41\":53},{\"_45\":46,\"_47\":46,\"_48\":126,\"_50\":127},{\"_22\":2347,\"_26\":132,\"_41\":53},{\"_45\":46,\"_47\":46,\"_48\":131,\"_50\":131},{\"_22\":2349,\"_26\":150,\"_41\":151},{\"_135\":2350,\"_147\":148,\"_48\":149},{\"_137\":138,\"_139\":140,\"_141\":142,\"_143\":144,\"_145\":146},{\"_22\":2352,\"_26\":156,\"_41\":157},{\"_36\":154,\"_111\":155},{\"_22\":2354,\"_26\":226,\"_41\":227},{\"_160\":2355,\"_48\":225},[2356,2357,2358,2359,2360,2361,2362,2363,2364,2365,2366,2367,2368,2369,2370,2371],{\"_111\":163,\"_48\":164,\"_36\":165},{\"_111\":167,\"_48\":168,\"_36\":169},{\"_111\":171,\"_48\":172,\"_36\":173},{\"_111\":175,\"_48\":102,\"_36\":176},{\"_111\":178,\"_48\":179,\"_36\":180},{\"_111\":182,\"_48\":183,\"_36\":184},{\"_111\":186,\"_48\":187,\"_36\":188},{\"_111\":190,\"_48\":191,\"_36\":192},{\"_111\":194,\"_48\":195,\"_36\":196},{\"_111\":198,\"_48\":199,\"_36\":200},{\"_111\":202,\"_48\":203,\"_36\":204},{\"_111\":206,\"_48\":207,\"_36\":208},{\"_111\":210,\"_48\":211,\"_36\":212},{\"_111\":214,\"_48\":215,\"_36\":216},{\"_111\":218,\"_36\":219,\"_48\":220},{\"_111\":222,\"_48\":223,\"_36\":224},{\"_22\":2373,\"_26\":249,\"_41\":250},{\"_107\":2374},[2375,2376,2377,2378,2379,2380],{\"_36\":232,\"_111\":233},{\"_111\":235,\"_36\":236},{\"_111\":238,\"_36\":239},{\"_111\":241,\"_36\":242},{\"_111\":244,\"_36\":245},{\"_111\":247,\"_36\":248},{\"_22\":2382,\"_26\":278,\"_41\":279},{\"_253\":2383,\"_277\":257},[2384,2386,2388,2390],{\"_135\":2385,\"_48\":260,\"_147\":261},{\"_137\":257,\"_139\":140,\"_141\":142,\"_143\":258,\"_145\":259},{\"_135\":2387,\"_48\":265,\"_147\":266},{\"_137\":257,\"_139\":140,\"_141\":142,\"_143\":258,\"_145\":264},{\"_135\":2389,\"_48\":270,\"_147\":271},{\"_137\":257,\"_139\":140,\"_141\":142,\"_143\":258,\"_145\":269},{\"_135\":2391,\"_48\":275,\"_147\":276},{\"_137\":257,\"_139\":140,\"_141\":142,\"_143\":144,\"_145\":274},{\"_22\":2393,\"_26\":284,\"_41\":53},{\"_45\":46,\"_47\":46,\"_48\":282,\"_50\":283},{\"_22\":2395,\"_26\":291,\"_41\":292},{\"_287\":288,\"_289\":290},\"actionData\",\"errors\"]\n");
  </script>
  <!--$-->
  <script>
   window.__reactRouterContext.streamController.close();
  </script>
  <!--/$-->
  <!--/$-->
  <script>
   $RC=function(b,c,e){c=document.getElementById(c);c.parentNode.removeChild(c);var a=document.getElementById(b);if(a){b=a.previousSibling;if(e)b.data="$!",a.setAttribute("data-dgst",e);else{e=b.parentNode;a=b.nextSibling;var f=0;do{if(a&&8===a.nodeType){var d=a.data;if("/$"===d)if(0===f)break;else f--;else"$"!==d&&"$?"!==d&&"$!"!==d||f++}d=a.nextSibling;e.removeChild(a);a=d}while(a);for(;c.firstChild;)e.insertBefore(c.firstChild,a);b.data="$"}b._reactRetry&&b._reactRetry()}};$RC("B:0","S:0")
  </script>
  <script>
   $RC("B:1","S:1")
  </script>
  <script crossorigin="anonymous" data-cf-beacon='{"rayId":"97b0ba6c59b88cbc","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"version":"2025.8.0","token":"c92bec86761b48c4b82b22527663131e"}' defer="" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015">
  </script>
  <script charset="" id="" src="https://520002804.collect.igodigital.com/collect.js" text="" type="text/javascript">
  </script>
  <script charset="" id="" type="text/javascript">
   var _etmc=[];_etmc.push(["setOrgId","520002804"]);_etmc.push(["trackPageView"]);
  </script>
  <script charset="" id="" type="text/javascript">
   _etmc.push(["setOrgId","520002804"]);_etmc.push(["setUserInfo",{email:google_tag_manager["rm"]["52123692"](9)}]);_etmc.push(["trackPageView"]);
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=document.createElement("script");a.type="text/javascript";a.async=!0;a.src="https://adtracker.pensebig.com.br/scripts/tracker.min.js";var b=document.getElementsByTagName("script")[0];b.parentNode.insertBefore(a,b)})();
  </script>
  <div style="display: none; visibility: hidden;">
   <script async="null" src="//carrefourbr.api.useinsider.com/ins.js?id=10006588">
   </script>
  </div>
  <script charset="" id="gtm-__utmzz-cookie-replicator" type="text/javascript">
   (function(h){function y(a){var b=["source","medium","campaign","term","content"];b=new RegExp("(utm_("+b.join("|")+"))\x3d.*?([^\x26#]*|$)","gi");b=a.match(b);var d;if(b){var e={};var p=b.length;for(d=0;d<p;d++)(a=b[d].split("\x3d"))&&(e[a[0]]=a[1])}else a.match(/((d|g)clid)=.*?([^&#]*|$)/g)&&(e={utm_source:"google",utm_medium:"cpc"});return e}function z(a){if(a){var b={"daum.net":{p:"q",n:"daum"},"eniro.se":{p:"search_word",n:"eniro "},"naver.com":{p:"query",n:"naver "},"yahoo.com":{p:"p",n:"yahoo"},
"msn.com":{p:"q",n:"msn"},"bing.com":{p:"q",n:"live"},"aol.com":{p:"q",n:"aol"},"lycos.com":{p:"q",n:"lycos"},"ask.com":{p:"q",n:"ask"},"altavista.com":{p:"q",n:"altavista"},"search.netscape.com":{p:"query",n:"netscape"},"cnn.com":{p:"query",n:"cnn"},"about.com":{p:"terms",n:"about"},"mamma.com":{p:"query",n:"mama"},"alltheweb.com":{p:"q",n:"alltheweb"},"voila.fr":{p:"rdata",n:"voila"},"search.virgilio.it":{p:"qs",n:"virgilio"},"baidu.com":{p:"wd",n:"baidu"},"alice.com":{p:"qs",n:"alice"},"yandex.com":{p:"text",
n:"yandex"},"najdi.org.mk":{p:"q",n:"najdi"},"seznam.cz":{p:"q",n:"seznam"},"search.com":{p:"q",n:"search"},"wp.pl":{p:"szukaj ",n:"wirtulana polska"},"online.onetcenter.org":{p:"qt",n:"o*net"},"szukacz.pl":{p:"q",n:"szukacz"},"yam.com":{p:"k",n:"yam"},"pchome.com":{p:"q",n:"pchome"},"kvasir.no":{p:"q",n:"kvasir"},"sesam.no":{p:"q",n:"sesam"},"ozu.es":{p:"q",n:"ozu "},"terra.com":{p:"query",n:"terra"},"mynet.com":{p:"q",n:"mynet"},"ekolay.net":{p:"q",n:"ekolay"},"rambler.ru":{p:"words",n:"rambler"},
google:{p:"q",n:"google"}},d=h.createElement("a"),e={};d.href=a;-1<d.hostname.indexOf("google")&&(n="google");b[n]?(a=b[n],a=new RegExp(a.p+"\x3d.*?([^\x26#]*|$)","gi"),d=d.search.match(a),e.source="SEO",e.medium="organic",e.term=(d?d[0].split("\x3d")[1]:"")||"(not provided)"):n!==q&&(e.source=d.hostname,e.medium="referral");return e}}function w(a,b,d,e,p){a=a+"\x3d"+b+";";d&&(a+="Expires\x3d"+d.toGMTString()+";");e&&(a+="Path\x3d"+e+";");p&&(a+="Domain\x3d"+p+";");h.cookie=a}function t(a){var b=
"; "+h.cookie;a=b.split("; "+a+"\x3d");if(1<a.length)return a.pop().split(";")[0]}function x(a){if(a){var b=h.createElement("a");b.href=a;try{return b.hostname.match(/[^.]*\.[^.]{2,3}(?:\.[^.]{2,3})?$/)[0]}catch(d){}}}var r=h.referrer,f={utmcsr:"direct",utmcmd:"direct",utmccn:"not set"},u=h.location.hostname,q=x(u),n=x(h.referrer),m=t("__utmzzses");u=0;var c=h.location.search.replace("?",""),l=h.location.hash.replace("#","");c=y(c+"#"+l);var g=z(r);l=t("__utmz")||t("__utmzz");r=[];var v={utm_source:"utmcsr",
utm_medium:"utmcmd",utm_campaign:"utmccn",utm_content:"utmcct",utm_term:"utmctr",gclid:"utmgclid",dclid:"utmdclid"},k;m&&n===q&&(g=c=null);if(c&&(c.utm_source||c.gclid||c.dclid)){for(k in c)"undefined"!==typeof c[k]&&(m=v[k],f[m]=c[k]);if(c.gclid&&c.utm_source)parseGoogleParamsSource(c);else if(c.gclid||c.dclid)f.utmcsr="google",f.utmcmd=f.utmgclid?"cpc":"cpm"}else if(g)f.utmcsr=g.source,f.utmcmd=g.medium,g.term&&(f.utmctr=g.term);else if(l)for(f={},l=l.split("|"),v=l.length,g=0;g<v;g++)m=l[g].split("\x3d"),
c=m[0].split(".").pop(),f[c]=m[1];for(k in f)"undefined"!==typeof f[k]&&r.push(k+"\x3d"+f[k]);w("__utmzz",r.join("|"),u,"/",q);w("__utmzzses",1,null,"/",q)})(document);
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=document.createElement("script");a.src="https://cdn-prod.securiti.ai/consent/cookie-consent-sdk-loader.js";a.setAttribute("data-tenant-uuid","e90cbf5f-2197-4288-b3ed-a2bee3367563");a.setAttribute("data-domain-uuid","b4c67b47-0415-44dd-b0b4-f0e2dc2e9688");a.setAttribute("data-backend-url","https://app.securiti.ai");a.setAttribute("data-skip-css","false");a.defer=!0;var b=document.head||document.body;b.appendChild(a)})();
  </script>
  <script charset="" id="" type="text/javascript">
   window.addEventListener("message",function(a){"consent_given"===a.data.message&&(console.log(a.data.consentStatuses),a.data.consentStatuses&&Object.keys(a.data.consentStatuses).forEach(function(b){a.data.consentStatuses[b]&&dataLayer.push({event:"userPrefUpdate",cookieAccepted:b})}))});
  </script>
  <style>
   .emfdbk{font-family:Ubuntu,sans-serif}.emfdbk img{max-width:100%;height:auto}.emfdbk__trigger{color:#fff;cursor:pointer;background-color:rgba(30,91,198,.87);border:none;border-radius:0 0 6px 6px;margin-left:auto;font-size:12px;transition:left .3s;display:block;position:fixed;top:50%;transform:rotate(-90deg)}.emfdbk__trigger:after{display:block}@media screen and (max-width:767px){.emfdbk__trigger{--width:5.5em;--height:1.5em;width:var(--width);height:var(--height);left:calc(-1*(var(--width)) + var(--height)*2 + .5em);line-height:2.6}.emfdbk__trigger:after{content:"Avalie";margin-top:-6px}}@media screen and (min-width:768px){.emfdbk__trigger{--width:10em;--height:3.3em;width:var(--width);height:var(--height);left:calc(-1*(var(--width)) + var(--height)*2 - 1.5em);font-size:14px;line-height:4.6}.emfdbk__trigger:hover{left:calc(-1*(var(--width)) + var(--height)*2 - .5em)}.emfdbk__trigger:after{content:"Avalie esta página"}}.emfdbk__modal{z-index:9999;opacity:0;visibility:hidden;width:100%;height:100%;transition:opacity .3s,visibility .3s;position:fixed;top:0;left:0}.emfdbk__modal--show{opacity:1;visibility:visible}.emfdbk__modal-backdrop{backdrop-filter:blur(10px);z-index:9998;opacity:0;visibility:hidden;pointer-events:auto;background:rgba(80,80,80,.6);width:100vw;height:100vh;transition:opacity .3s,visibility .3s;position:fixed;top:0;left:0}.emfdbk__modal-backdrop--show{opacity:1;visibility:visible}.emfdbk__modal-panel{z-index:10000;opacity:0;visibility:hidden;pointer-events:auto;border-radius:8px;width:100%;max-width:90vw;padding:0;transition:all .3s;position:fixed;top:10%;left:50%;overflow:hidden;transform:translate(-50%)scale(.9);box-shadow:0 20px 60px rgba(0,0,0,.3)}@media screen and (min-width:768px){.emfdbk__modal-panel{max-width:400px;top:50%;transform:translate(-50%,-40%)scale(.9)}}.emfdbk__modal-panel--show{opacity:1;visibility:visible;transform:translate(-50%)scale(1)}@media screen and (min-width:768px){.emfdbk__modal-panel--show{top:50%;transform:translate(-50%,-50%)scale(1)}}.emfdbk__modal-panel input[type=radio]{display:none}.emfdbk__modal-panel fieldset{border:none}.emfdbk__success{z-index:10001;opacity:0;visibility:hidden;background:#1e5bc6;border:4px solid #1e5bc6;border-radius:8px;width:100%;max-width:90vw;max-height:90vh;transition:all .3s;position:fixed;top:50%;left:50%;overflow-y:auto;transform:translate(-50%,-50%);box-shadow:0 20px 60px rgba(0,0,0,.3)}.emfdbk__success--show{opacity:1;visibility:visible}@media screen and (min-width:768px){.emfdbk__success{max-width:500px;max-height:200px}}.emfdbk__success__header{color:#fff;background-color:#1e5bc6;border-radius:8px 8px 0 0;width:100%;padding:20px}.emfdbk__success__header__title{margin:0 0 8px;padding:0;font-size:18px;font-weight:600}.emfdbk__success__header__subtitle{opacity:.9;margin:0;padding:0;font-size:14px}.emfdbk__success__footer{text-align:right;background:#f9f9f9;border:none;padding:20px}.emfdbk__form__header{color:#fff;box-sizing:border-box;background-color:#1e5bc6;border-radius:8px 8px 0 0;width:100%;padding:21px 18px 11px}.emfdbk__form__header__title{padding:0;font-size:13px;font-weight:600;line-height:20px}@media screen and (min-width:768px){.emfdbk__form__header__title{font-size:14px}}.emfdbk__form__header__subtitle{margin:0;padding:0;font-size:13px;line-height:20px}@media screen and (min-width:768px){.emfdbk__form__header__subtitle{font-size:14px}}.emfdbk__form__body{background:#fff;padding-top:10px}.emfdbk__form__emotions{text-align:center;margin:0;padding:10px 15px}.emfdbk__form__emotions label{width:1em;height:1em;-webkit-mask-image:var(--svg);-webkit-mask-image:var(--svg);-webkit-mask-image:var(--svg);-webkit-mask-image:var(--svg);mask-image:var(--svg);cursor:pointer;color:#777;background:currentColor;border:2px solid transparent;border-radius:50%;justify-content:center;align-items:center;width:45px;height:45px;margin:0 6px;padding:8px;transition:all .3s;display:inline-flex;-webkit-mask-size:100% 100%;mask-size:100% 100%;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat}.emfdbk__form__emotions label:first-of-type,.emfdbk__form__emotions label:nth-of-type(2){--svg:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 37 38'%3E%3Cg stroke='black' stroke-linecap='round' stroke-linejoin='round' clip-path='url(%23a)'%3E%3Cpath stroke-width='2' d='M18.429 33.107c7.633 0 13.821-6.188 13.821-13.822 0-7.633-6.188-13.821-13.821-13.821-7.634 0-13.822 6.188-13.822 13.821 0 7.634 6.188 13.822 13.822 13.822Z'/%3E%3Cpath stroke-width='3' d='M13.821 16.214h.016m9.199 0h.015'/%3E%3Cpath stroke-width='2' d='M14.59 24.276a5.375 5.375 0 0 1 7.678 0'/%3E%3C/g%3E%3Cdefs%3E%3CclipPath id='a'%3E%3Cpath fill='%23fff' d='M0 .857h36.857v36.857H0z'/%3E%3C/clipPath%3E%3C/defs%3E%3C/svg%3E")}.emfdbk__form__emotions label:nth-of-type(3){--svg:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 37 38'%3E%3Cg stroke='black' stroke-linecap='round' stroke-linejoin='round' clip-path='url(%23a)'%3E%3Cpath stroke-width='2' d='M18.429 33.107c7.633 0 13.821-6.188 13.821-13.822 0-7.633-6.188-13.821-13.821-13.821-7.634 0-13.822 6.188-13.822 13.821 0 7.634 6.188 13.822 13.822 13.822Z'/%3E%3Cpath stroke-width='3' d='M13.821 16.214h.016m9.199 0h.015'/%3E%3Cpath stroke-width='2' d='M13.821 23.893h9.215'/%3E%3C/g%3E%3Cdefs%3E%3CclipPath id='a'%3E%3Cpath fill='%23fff' d='M0 .857h36.857v36.857H0z'/%3E%3C/clipPath%3E%3C/defs%3E%3C/svg%3E")}.emfdbk__form__emotions label:nth-of-type(4){--svg:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 37 38'%3E%3Cg stroke='black' stroke-linecap='round' stroke-linejoin='round' clip-path='url(%23a)'%3E%3Cpath stroke-width='2' d='M18.429 33.107c7.633 0 13.821-6.188 13.821-13.822 0-7.633-6.188-13.821-13.821-13.821-7.634 0-13.822 6.188-13.822 13.821 0 7.634 6.188 13.822 13.822 13.822Z'/%3E%3Cpath stroke-width='3' d='M13.821 16.214h.016m9.199 0h.015'/%3E%3Cpath stroke-width='2' d='M14.59 23.893a5.376 5.376 0 0 0 7.678 0'/%3E%3C/g%3E%3Cdefs%3E%3CclipPath id='a'%3E%3Cpath fill='%23fff' d='M0 .857h36.857v36.857H0z'/%3E%3C/clipPath%3E%3C/defs%3E%3C/svg%3E")}.emfdbk__form__emotions label:nth-of-type(5){--svg:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 37 38'%3E%3Cg stroke='black' stroke-linecap='round' stroke-linejoin='round' clip-path='url(%23a)'%3E%3Cpath stroke-width='2' d='M18.429 33.107c7.633 0 13.821-6.188 13.821-13.822 0-7.633-6.188-13.821-13.821-13.821-7.634 0-13.822 6.188-13.822 13.821 0 7.634 6.188 13.822 13.822 13.822Z'/%3E%3Cpath stroke-width='3' d='M13.821 14.678h.016m9.199 0h.015'/%3E%3Cpath stroke-width='2' d='M24.572 20.821H12.286m0 0a6.143 6.143 0 0 0 12.286 0H12.286Z'/%3E%3C/g%3E%3Cdefs%3E%3CclipPath id='a'%3E%3Cpath fill='%23fff' d='M0 .857h36.857v36.857H0z'/%3E%3C/clipPath%3E%3C/defs%3E%3C/svg%3E")}.emfdbk__form__emotions label:hover{color:#1e5bc6}.emfdbk__form__emotions input[type=radio]:checked+label{color:#1e5bc6}.emfdbk__form__emotions-error{color:#721c24;text-align:center;background-color:#f8d7da;border-radius:4px;margin:0 20px;padding:8px 0;font-size:12px}.emfdbk__form__comment{padding:10px 20px}.emfdbk__form__comment__label{color:#333;margin-bottom:12px;font-size:14px;font-weight:600;display:block}.emfdbk__form__comment__textarea{resize:none;background-color:#fff;border:1px solid #ddd;border-radius:8px;width:100%;height:100px;min-height:100px;max-height:150px;margin-top:0;padding:12px;font-family:inherit;font-size:14px;line-height:1.5;transition:border-color .3s}.emfdbk__form__comment__textarea:focus{background-color:#fff;border-color:#1e5bc6;outline-color:#1e5bc6}.emfdbk__form__comment__textarea::placeholder{color:#999}.emfdbk__form__comment__textarea::placeholder{color:#999}.emfdbk__form__actions{border-top:1px solid #eee;justify-content:end;gap:8px;padding:0 20px 30px;display:flex}.emfdbk__tooltip{margin-top:6px;margin-bottom:20px;padding-top:3px;padding-left:3px;display:block;position:relative}@media screen and (max-width:767px){.emfdbk__tooltip{margin-bottom:40px}}.emfdbk__tooltip__trigger{align-items:center;gap:4px;padding:6px 0;font-size:14px;display:flex}.emfdbk__tooltip__icon{cursor:help}.emfdbk__tooltip__balloon{z-index:10002;background-color:#d2d2d2;border-radius:9px;width:max-content;max-width:30em;padding:14px 16px;font-size:12px;line-height:20px;display:none;position:absolute;top:100%;left:4px;box-shadow:0 2px 10px rgba(0,0,0,.2)}@media screen and (max-width:767px){.emfdbk__tooltip__balloon{width:100%;max-width:100%;margin-top:-4px;position:relative;top:100%;left:0}}.emfdbk__maxlength{color:#999;text-align:right;padding-top:8px;padding-left:0;font-size:12px;display:block}.emfdbk__close,.emfdbk__submit{cursor:pointer;color:#fff;background-color:#1e5bc6;border:none;border-radius:4px;padding:10px 20px;font-size:16px;font-weight:700;transition:all .3s}@media screen and (min-width:768px){.emfdbk__close,.emfdbk__submit{font-size:14px}}.emfdbk__close:disabled,.emfdbk__submit:disabled{cursor:not-allowed;background-color:#d9d9d9}.emfdbk__close:hover:not(:disabled),.emfdbk__submit:hover:not(:disabled){background-color:#1a4fb0}
  </style>
  <script charset="" id="" type="text/javascript">
   !function(){var k=500,d=function(a){return document.getElementsByClassName(a)[0]},q=function(){var a=d("emfdbk__modal"),b=d("emfdbk__modal-backdrop"),c=d("emfdbk__modal-panel");a.classList.add("emfdbk__modal--show");b.classList.add("emfdbk__modal-backdrop--show");c.classList.add("emfdbk__modal-panel--show")},n=function(){var a=d("emfdbk__modal"),b=d("emfdbk__modal-backdrop"),c=d("emfdbk__modal-panel"),l=d("emfdbk__success");a.classList.remove("emfdbk__modal--show");b.classList.remove("emfdbk__modal-backdrop--show");
c.classList.remove("emfdbk__modal-panel--show");l.classList.remove("emfdbk__success--show")},t=function(){var a=document.querySelector("form");a&&a.reset();(a=document.querySelector('textarea[name\x3d"comment"]'))&&(a.value="");(a=d("emfdbk__maxlength"))&&(a.textContent="0/".concat(k," caracteres restantes"));document.querySelectorAll('input[type\x3d"radio"]').forEach(function(b){b.checked=!1});r()},w=function(){q();p()},x=function(){n()},y=function(){t();n()},z=function(){p();r()},A=function(a){var b=
d("emfdbk__maxlength");b&&(a=a.target,b.textContent="".concat(a.value.length,"/").concat(k," caracteres restantes"));p()},p=function(){var a=document.getElementById("emfdbk__submit");a&&a.removeAttribute("disabled")},r=function(){var a=document.querySelector(".emfdbk__form__emotions-error");a&&a.remove()},B=function(a){a.preventDefault();a=Object.fromEntries(new FormData(a.target));if(!a.emotion||0===a.emotion.trim().length){var b;(a=document.querySelector(".emfdbk__form__emotions-error"))&&a.remove();
a=document.createElement("div");a.className="emfdbk__form__emotions-error";a.textContent="Selecione uma das op\u00e7\u00f5es abaixo";var c=document.querySelector(".emfdbk__form__emotions");c&&(null===(b=c.parentNode)||void 0===b||b.insertBefore(a,c));return!1}return void 0!==window.dataLayer&&(window.dataLayer.push({event:"emotion_feedback",feedback:void 0}),window.dataLayer.push({event:"emotion_feedback",feedback:{emotion:a.emotion,comment:a.comment}})),d("emfdbk__modal-panel").classList.remove("emfdbk__modal-panel--show"),
d("emfdbk__success").classList.add("emfdbk__success--show"),t(),!1};(function(){var a=document.createElement("button");a.className="emfdbk__trigger";var b=document.createElement("div");b.className="emfdbk__modal";b.innerHTML='\n  \x3cdiv class\x3d"emfdbk__modal-panel"\x3e\x3c/div\x3e\n  \x3cdiv class\x3d"emfdbk__success"\x3e\n    \x3cdiv class\x3d"emfdbk__success__header"\x3e\n      \x3cp class\x3d"emfdbk__success__header__title"\x3eObrigado pelo seu feedback!\x3c/p\x3e\n      \x3cp class\x3d"emfdbk__success__header__subtitle"\x3eSeu feedback nos ajuda a melhorar a sua experi\u00eancia.\x3c/p\x3e\n    \x3c/div\x3e\n    \x3cfieldset class\x3d"emfdbk__success__footer"\x3e\n      \x3cbutton class\x3d"emfdbk__close"\x3eFechar\x3c/button\x3e\n    \x3c/fieldset\x3e\n  \x3c/div\x3e\n  \x3cdiv class\x3d"emfdbk__modal-backdrop" /\x3e\n';
var c=document.createElement("form");c.innerHTML='\n  \x3cdiv class\x3d"emfdbk__form__header"\x3e\n    \x3cp class\x3d"emfdbk__form__header__title"\x3eComo voc\u00ea avalia a experi\u00eancia nessa p\u00e1gina?\x3c/p\x3e\n    \x3cp class\x3d"emfdbk__form__header__subtitle"\x3eSua opini\u00e3o \u00e9 muito importante para n\u00f3s, compartilhe anonimamente o seu Feedback!!\x3c/p\x3e\n  \x3c/div\x3e\n\n  \x3cdiv class\x3d"emfdbk__form__body"\x3e\n    \x3cfieldset class\x3d"emfdbk__form__emotions"\x3e\n      \x3cinput type\x3d"radio" name\x3d"emotion" value\x3d"1" id\x3d"emfdbk__emotion-1" /\x3e\n      \x3clabel for\x3d"emfdbk__emotion-1"\x3e\x3c/label\x3e\n      \n      \x3cinput type\x3d"radio" name\x3d"emotion" value\x3d"2" id\x3d"emfdbk__emotion-2" /\x3e\n      \x3clabel for\x3d"emfdbk__emotion-2"\x3e\x3c/label\x3e\n\n      \x3cinput type\x3d"radio" name\x3d"emotion" value\x3d"3" id\x3d"emfdbk__emotion-3" /\x3e\n      \x3clabel for\x3d"emfdbk__emotion-3"\x3e\x3c/label\x3e\n\n      \x3cinput type\x3d"radio" name\x3d"emotion" value\x3d"4" id\x3d"emfdbk__emotion-4" /\x3e\n      \x3clabel for\x3d"emfdbk__emotion-4"\x3e\x3c/label\x3e\n\n      \x3cinput type\x3d"radio" name\x3d"emotion" value\x3d"5" id\x3d"emfdbk__emotion-5" /\x3e\n      \x3clabel for\x3d"emfdbk__emotion-5"\x3e\x3c/label\x3e\n    \x3c/fieldset\x3e\n\n    \x3cfieldset class\x3d"emfdbk__form__comment"\x3e\n      \x3clabel class\x3d"emfdbk__form__comment__label"\x3eGostaria de acrescentar mais detalhes?\x3c/label\x3e\n      \x3ctextarea class\x3d"emfdbk__form__comment__textarea" name\x3d"comment" maxlength\x3d"'.concat(k,
'" placeholder\x3d"Digite o texto aqui"\x3e\x3c/textarea\x3e\n      \x3cspan class\x3d"emfdbk__maxlength"\x3e0/').concat(k,' caracteres restantes\x3c/span\x3e\n\n      \x3cspan class\x3d"emfdbk__tooltip"\x3e\n        \x3cspan class\x3d"emfdbk__tooltip__trigger" aria-haspopup\x3d"true"\x3e\n          \x3csvg class\x3d"emfdbk__tooltip__icon" xmlns\x3d"http://www.w3.org/2000/svg" width\x3d"24" height\x3d"24" viewBox\x3d"0 0 24 24"\x3e\x3cpath fill\x3d"currentColor" d\x3d"M12 17q.425 0 .713-.288T13 16v-4q0-.425-.288-.712T12 11t-.712.288T11 12v4q0 .425.288.713T12 17m0-8q.425 0 .713-.288T13 8t-.288-.712T12 7t-.712.288T11 8t.288.713T12 9m0 13q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22m0-2q3.35 0 5.675-2.325T20 12t-2.325-5.675T12 4T6.325 6.325T4 12t2.325 5.675T12 20m0-8"/\x3e\x3c/svg\x3e\n          \x3cspan\x3eN\u00e3o inclua informa\u00e7\u00f5es confidenciais\x3c/span\x3e\n        \x3c/span\x3e\n        \x3cspan class\x3d"emfdbk__tooltip__balloon"\x3eAs informa\u00e7\u00f5es confidencias s\u00e3o dados que precisam ser protegidos. Por exemplo, n\u00e3o inclua senhas, n\u00fameros de cart\u00e3o de cr\u00e9dito nem dados pessoais.\x3c/span\x3e\n      \x3c/span\x3e\n    \x3c/fieldset\x3e\n    \n    \x3cfieldset class\x3d"emfdbk__form__actions"\x3e\n      \x3cbutton class\x3d"emfdbk__close" type\x3d"reset"\x3eCancelar\x3c/button\x3e\n      \x3cbutton id\x3d"emfdbk__submit" class\x3d"emfdbk__submit" type\x3d"submit"\x3eEnviar\x3c/button\x3e\n    \x3c/fieldset\x3e\n  \x3c/div\x3e\n');
var l=b.getElementsByClassName("emfdbk__modal-panel")[0];null==l||l.appendChild(c);var m=document.createElement("div");m.className="emfdbk";m.appendChild(a);m.appendChild(b);b=function(){try{var e=document.getElementsByClassName("emfdbk")[0];e&&e.remove();document.body.appendChild(m)}catch(f){}!function(){if(void 0!==window.dataLayer){var f=window.dataLayer.push;window.dataLayer.push=function(u){var C=f.call(window.dataLayer,u);return"pageView"===u.event&&q(),C}}}();a.addEventListener("click",w);
var v=d("emfdbk__modal-backdrop");v.addEventListener("click",function(f){f.target===v&&n()});document.querySelectorAll(".emfdbk__close:not([type\x3d'reset'])").forEach(function(f){f.addEventListener("click",x)});(e=document.querySelector(".emfdbk__close[type\x3d'reset']"))&&e.addEventListener("click",y);c.addEventListener("change",z);c.addEventListener("submit",B);(e=c.getElementsByTagName("textarea")[0])&&e.addEventListener("input",A);e=c.querySelector(".emfdbk__tooltip__icon");var g=c.querySelector(".emfdbk__tooltip__balloon");
if(e&&g){var h=!1;e.addEventListener("click",function(f){window.innerWidth<=767&&(f.preventDefault(),f.stopPropagation(),h?(g.style.display="none",h=!1):(g.style.display="block",h=!0))});document.addEventListener("click",function(){window.innerWidth<=767&&h&&(g.style.display="none",h=!1)});e.addEventListener("mouseenter",function(){window.innerWidth<=767||(g.style.display="block")});e.addEventListener("mouseleave",function(){window.innerWidth<=767||(g.style.display="none")})}};"loading"===document.readyState?
window.addEventListener("load",b):b()})()}();
  </script>
  <iframe height="0" style="display: none; visibility: hidden;" width="0">
  </iframe>
  <div class="emfdbk">
   <button class="emfdbk__trigger">
   </button>
   <div class="emfdbk__modal">
    <div class="emfdbk__modal-panel">
     <form>
      <div class="emfdbk__form__header">
       <p class="emfdbk__form__header__title">
        Como você avalia a experiência nessa página?
       </p>
       <p class="emfdbk__form__header__subtitle">
        Sua opinião é muito importante para nós, compartilhe anonimamente o seu Feedback!!
       </p>
      </div>
      <div class="emfdbk__form__body">
       <fieldset class="emfdbk__form__emotions">
        <input id="emfdbk__emotion-1" name="emotion" type="radio" value="1"/>
        <label for="emfdbk__emotion-1">
        </label>
        <input id="emfdbk__emotion-2" name="emotion" type="radio" value="2"/>
        <label for="emfdbk__emotion-2">
        </label>
        <input id="emfdbk__emotion-3" name="emotion" type="radio" value="3"/>
        <label for="emfdbk__emotion-3">
        </label>
        <input id="emfdbk__emotion-4" name="emotion" type="radio" value="4"/>
        <label for="emfdbk__emotion-4">
        </label>
        <input id="emfdbk__emotion-5" name="emotion" type="radio" value="5"/>
        <label for="emfdbk__emotion-5">
        </label>
       </fieldset>
       <fieldset class="emfdbk__form__comment">
        <label class="emfdbk__form__comment__label">
         Gostaria de acrescentar mais detalhes?
        </label>
        <textarea class="emfdbk__form__comment__textarea" maxlength="500" name="comment" placeholder="Digite o texto aqui"></textarea>
        <span class="emfdbk__maxlength">
         0/500 caracteres restantes
        </span>
        <span class="emfdbk__tooltip">
         <span aria-haspopup="true" class="emfdbk__tooltip__trigger">
          <svg class="emfdbk__tooltip__icon" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
           <path d="M12 17q.425 0 .713-.288T13 16v-4q0-.425-.288-.712T12 11t-.712.288T11 12v4q0 .425.288.713T12 17m0-8q.425 0 .713-.288T13 8t-.288-.712T12 7t-.712.288T11 8t.288.713T12 9m0 13q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22m0-2q3.35 0 5.675-2.325T20 12t-2.325-5.675T12 4T6.325 6.325T4 12t2.325 5.675T12 20m0-8" fill="currentColor">
           </path>
          </svg>
          <span>
           Não inclua informações confidenciais
          </span>
         </span>
         <span class="emfdbk__tooltip__balloon">
          As informações confidencias são dados que precisam ser protegidos. Por exemplo, não inclua senhas, números de cartão de crédito nem dados pessoais.
         </span>
        </span>
       </fieldset>
       <fieldset class="emfdbk__form__actions">
        <button class="emfdbk__close" type="reset">
         Cancelar
        </button>
        <button class="emfdbk__submit" id="emfdbk__submit" type="submit">
         Enviar
        </button>
       </fieldset>
      </div>
     </form>
    </div>
    <div class="emfdbk__success">
     <div class="emfdbk__success__header">
      <p class="emfdbk__success__header__title">
       Obrigado pelo seu feedback!
      </p>
      <p class="emfdbk__success__header__subtitle">
       Seu feedback nos ajuda a melhorar a sua experiência.
      </p>
     </div>
     <fieldset class="emfdbk__success__footer">
      <button class="emfdbk__close">
       Fechar
      </button>
     </fieldset>
    </div>
    <div class="emfdbk__modal-backdrop">
    </div>
   </div>
  </div>
  <div style="display: none;">
   <img alt="" aria-hidden="true" height="0" src="https://nova.collect.igodigital.com/c2/520002804/track_page_view?payload=%7B%22title%22%3A%22Carrefour%3A%20As%20melhores%20promo%C3%A7%C3%B5es%20para%20voc%C3%AA%20economizar%22%2C%22url%22%3A%22https%3A%2F%2Fwww.carrefour.com.br%2F%22%2C%22referrer%22%3A%22https%3A%2F%2Fwww.carrefour.com.br%2Falameda-servicos%22%7D" style="display: none;" title="blank image" width="0"/>
  </div>
  <div style="display: none;">
   <img alt="" aria-hidden="true" height="0" src="https://nova.collect.igodigital.com/c2/520002804/track_page_view?payload=%7B%22title%22%3A%22Carrefour%3A%20As%20melhores%20promo%C3%A7%C3%B5es%20para%20voc%C3%AA%20economizar%22%2C%22url%22%3A%22https%3A%2F%2Fwww.carrefour.com.br%2F%22%2C%22referrer%22%3A%22https%3A%2F%2Fwww.carrefour.com.br%2Falameda-servicos%22%2C%22user_info%22%3A%7B%22email%22%3Anull%7D%7D" style="display: none;" title="blank image" width="0"/>
  </div>
  <script src="https://cdn-prod.securiti.ai/consent/cookie-consent-sdk-latest.js ">
  </script>
  <script id="common-script" src="https://service.force.com/embeddedservice/5.0/utils/common.min.js" type="text/javascript">
  </script>
  <script id="liveagent-esw-script" src="https://service.force.com/embeddedservice/5.0/client/liveagent.esw.min.js" type="text/javascript">
  </script>
  <form enctype="multipart/form-data" id="fileUploadForm" method="post" target="fileUploadIframe">
   <input id="fileSelector" name="file" style="display: none;" type="file"/>
   <input name="filename" type="hidden"/>
  </form>
  <iframe id="fileUploadIframe" name="fileUploadIframe" style="display: none;" title="FileUploadFrame">
  </iframe>
  <iframe id="esw_storage_iframe" src="https://service.force.com/embeddedservice/5.0/esw.php?parent=https://www.carrefour.com.br/" style="display: none;" title="Live Chat Metadata">
  </iframe>
  <script charset="" id="" type="text/javascript">
   !function(d,g,e){d.TiktokAnalyticsObject=e;var a=d[e]=d[e]||[];a.methods="page track identify instances debug on off once ready alias group enableCookie disableCookie".split(" ");a.setAndDefer=function(b,c){b[c]=function(){b.push([c].concat(Array.prototype.slice.call(arguments,0)))}};for(d=0;d<a.methods.length;d++)a.setAndDefer(a,a.methods[d]);a.instance=function(b){b=a._i[b]||[];for(var c=0;c<a.methods.length;c++)a.setAndDefer(b,a.methods[c]);return b};a.load=function(b,c){var f="https://analytics.tiktok.com/i18n/pixel/events.js";
a._i=a._i||{};a._i[b]=[];a._i[b]._u=f;a._t=a._t||{};a._t[b]=+new Date;a._o=a._o||{};a._o[b]=c||{};c=document.createElement("script");c.type="text/javascript";c.async=!0;c.src=f+"?sdkid\x3d"+b+"\x26lib\x3d"+e;b=document.getElementsByTagName("script")[0];b.parentNode.insertBefore(c,b)};a.load("CH620V3C77UDT6H4LJFG");a.identify({sha256_email:google_tag_manager["rm"]["52123692"](25)||"",sha256_phone:google_tag_manager["rm"]["52123692"](26)||"",external_id:google_tag_manager["rm"]["52123692"](27)||""});a.page()}(window,document,"ttq");
  </script>
  <script charset="" id="" type="text/javascript">
   (function(a,b,c,d){a[c]=a[c]||[];a[c].push({eventType:"init",value:d,dc:"us"});a=b.getElementsByTagName("script")[0];b=b.createElement("script");b.async=!0;b.src="https://tags.creativecdn.com/zOEkqTmOFIKpuRyz1LKN.js";a.parentNode.insertBefore(b,a)})(window,document,"rtbhEvents","zOEkqTmOFIKpuRyz1LKN");
  </script>
  <script charset="" id="" type="text/javascript">
   (rtbhEvents=window.rtbhEvents||[]).push({eventType:"home"},{eventType:"uid",id:google_tag_manager["rm"]["52123692"](28)});
  </script>
  <script charset="" id="gtm-__utmzz-cookie-replicator" type="text/javascript">
   (function(h){function y(a){var b=["source","medium","campaign","term","content"];b=new RegExp("(utm_("+b.join("|")+"))\x3d.*?([^\x26#]*|$)","gi");b=a.match(b);var d;if(b){var e={};var p=b.length;for(d=0;d<p;d++)(a=b[d].split("\x3d"))&&(e[a[0]]=a[1])}else a.match(/((d|g)clid)=.*?([^&#]*|$)/g)&&(e={utm_source:"google",utm_medium:"cpc"});return e}function z(a){if(a){var b={"daum.net":{p:"q",n:"daum"},"eniro.se":{p:"search_word",n:"eniro "},"naver.com":{p:"query",n:"naver "},"yahoo.com":{p:"p",n:"yahoo"},
"msn.com":{p:"q",n:"msn"},"bing.com":{p:"q",n:"live"},"aol.com":{p:"q",n:"aol"},"lycos.com":{p:"q",n:"lycos"},"ask.com":{p:"q",n:"ask"},"altavista.com":{p:"q",n:"altavista"},"search.netscape.com":{p:"query",n:"netscape"},"cnn.com":{p:"query",n:"cnn"},"about.com":{p:"terms",n:"about"},"mamma.com":{p:"query",n:"mama"},"alltheweb.com":{p:"q",n:"alltheweb"},"voila.fr":{p:"rdata",n:"voila"},"search.virgilio.it":{p:"qs",n:"virgilio"},"baidu.com":{p:"wd",n:"baidu"},"alice.com":{p:"qs",n:"alice"},"yandex.com":{p:"text",
n:"yandex"},"najdi.org.mk":{p:"q",n:"najdi"},"seznam.cz":{p:"q",n:"seznam"},"search.com":{p:"q",n:"search"},"wp.pl":{p:"szukaj ",n:"wirtulana polska"},"online.onetcenter.org":{p:"qt",n:"o*net"},"szukacz.pl":{p:"q",n:"szukacz"},"yam.com":{p:"k",n:"yam"},"pchome.com":{p:"q",n:"pchome"},"kvasir.no":{p:"q",n:"kvasir"},"sesam.no":{p:"q",n:"sesam"},"ozu.es":{p:"q",n:"ozu "},"terra.com":{p:"query",n:"terra"},"mynet.com":{p:"q",n:"mynet"},"ekolay.net":{p:"q",n:"ekolay"},"rambler.ru":{p:"words",n:"rambler"},
google:{p:"q",n:"google"}},d=h.createElement("a"),e={};d.href=a;-1<d.hostname.indexOf("google")&&(n="google");b[n]?(a=b[n],a=new RegExp(a.p+"\x3d.*?([^\x26#]*|$)","gi"),d=d.search.match(a),e.source="SEO",e.medium="organic",e.term=(d?d[0].split("\x3d")[1]:"")||"(not provided)"):n!==q&&(e.source=d.hostname,e.medium="referral");return e}}function w(a,b,d,e,p){a=a+"\x3d"+b+";";d&&(a+="Expires\x3d"+d.toGMTString()+";");e&&(a+="Path\x3d"+e+";");p&&(a+="Domain\x3d"+p+";");h.cookie=a}function t(a){var b=
"; "+h.cookie;a=b.split("; "+a+"\x3d");if(1<a.length)return a.pop().split(";")[0]}function x(a){if(a){var b=h.createElement("a");b.href=a;try{return b.hostname.match(/[^.]*\.[^.]{2,3}(?:\.[^.]{2,3})?$/)[0]}catch(d){}}}var r=h.referrer,f={utmcsr:"direct",utmcmd:"direct",utmccn:"not set"},u=h.location.hostname,q=x(u),n=x(h.referrer),m=t("__utmzzses");u=0;var c=h.location.search.replace("?",""),l=h.location.hash.replace("#","");c=y(c+"#"+l);var g=z(r);l=t("__utmz")||t("__utmzz");r=[];var v={utm_source:"utmcsr",
utm_medium:"utmcmd",utm_campaign:"utmccn",utm_content:"utmcct",utm_term:"utmctr",gclid:"utmgclid",dclid:"utmdclid"},k;m&&n===q&&(g=c=null);if(c&&(c.utm_source||c.gclid||c.dclid)){for(k in c)"undefined"!==typeof c[k]&&(m=v[k],f[m]=c[k]);if(c.gclid&&c.utm_source)parseGoogleParamsSource(c);else if(c.gclid||c.dclid)f.utmcsr="google",f.utmcmd=f.utmgclid?"cpc":"cpm"}else if(g)f.utmcsr=g.source,f.utmcmd=g.medium,g.term&&(f.utmctr=g.term);else if(l)for(f={},l=l.split("|"),v=l.length,g=0;g<v;g++)m=l[g].split("\x3d"),
c=m[0].split(".").pop(),f[c]=m[1];for(k in f)"undefined"!==typeof f[k]&&r.push(k+"\x3d"+f[k]);w("__utmzz",r.join("|"),u,"/",q);w("__utmzzses",1,null,"/",q)})(document);
  </script>
  <script async="" src="https://x.cnt.my/async/track/?r=0.6799591839893451">
  </script>
  <script async="" src="https://x.cnt.my/async/track/?r=0.9953773118934264">
  </script>
  <script async="" src="https://x.cnt.my/async/track/?r=0.021488878328589922">
  </script>
  <script async="" src="https://x.cnt.my/async/track/?r=0.050175826894010234">
  </script>
  <script async="" src="https://x.cnt.my/async/track/?r=0.9575103255430097">
  </script>
  <script charset="" id="xcntmyAsync" type="text/javascript">
   (function(){var a=document.createElement("script");escape(document.referrer);a.async=!0;a.src=(document.location.protocol==="https:"?"https:":"http:")+"//x.cnt.my/async/track/?r\x3d"+Math.random();var b=document.getElementById("xcntmyAsync");b.parentNode.insertBefore(a,b)})();
  </script>
  <script charset="" id="" type="text/javascript">
   var keyValuePairs=location.search.slice(1).split("\x26"),retorno="",d=new Date,dias=1;d.setTime(d.getTime()+dias*24*60*60*1E3);var expires="expires\x3d"+d.toGMTString();
keyValuePairs.forEach(function(a){a=a.split("\x3d");a[0]=="click_id"&&(document.cookie="clickCityAdsIDShopping\x3d"+a[1]+"; "+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="utm_source"&&(document.cookie="origem\x3d"+a[1]+"; "+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="gclid"&&(document.cookie="origem\x3dadwords;"+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="utm_content"&&(document.cookie="loja\x3dadwords;"+expires+";domain\x3d.carrefour.com.br;path\x3d/")});
  </script>
  <img aria-hidden="true" src="https://smartbmc.com.br/i/17665/prod/undefined" style="height: 0px !important; width: 0px !important; visibility: hidden !important; display: inherit !important; margin: 0px !important; border: 0px !important; padding: 0px !important;"/>
  <script id="_aw_script_0" src="https://assets.soreto.com/scripts/soreto.min.js" type="text/javascript">
  </script>
  <img height="0" id="xcnt-img-0.26160581078458356" src="//x.cnt.my/px/?r=0.16090043547691824&amp;dom=www.carrefour.com.br&amp;tz=180&amp;sw=625&amp;sh=494&amp;ow=625&amp;oh=494&amp;iw=625&amp;ih=494&amp;scd=24&amp;url=https%3A%2F%2Fwww.carrefour.com.br%2F&amp;ref=https%3A%2F%2Fwww.carrefour.com.br%2Falameda-servicos" style="display: none !important; width: 0px !important; height: 0px !important;" width="0"/>
  <script async="" id="xcnt-pars" src="//x.cnt.my/async/parser/www.carrefour.com.br.js?r=4.00&amp;dom=www.carrefour.com.br">
  </script>
  <img frameborder="0" height="1" scrolling="no" src="https://sync-service.net/user-sync?pl=community&amp;token=Pd8djH8rJJkKk2p&amp;uid=zq1knqbeK-BvXIWBxwfK3IQdIAAj2aF3Yn3e3pCLtpw" style="display:none" width="1"/>
  <script src="https://d.la3-c1-ia7.salesforceliveagent.com/chat/rest/EmbeddedService/EmbeddedServiceConfig.jsonp?Settings.prefix=EmbeddedService&amp;org_id=00DHs00000NDcMH&amp;EmbeddedServiceConfig.configName=Atendimento_Chat_Varejo_Carrefour&amp;callback=embedded_svc.liveAgentAPI.handleChatSettings&amp;version=48&amp;EmbeddedServiceConfig.language=pt-BR" type="text/javascript">
  </script>
  <script id="invite-esw-script" src="https://service.force.com/embeddedservice/5.0/client/invite.esw.min.js" type="text/javascript">
  </script>
  <div class="embeddedServiceHelpButton" style="display: none;">
   <div class="helpButton">
    <button class="uiButton no-hover helpButtonEnabled" href="javascript:void(0)">
     <span aria-hidden="true" class="embeddedServiceIcon" data-icon="" style="display: inline-block;">
     </span>
     <span aria-atomic="true" aria-live="polite" class="helpButtonLabel" id="helpButtonSpan">
      <span class="assistiveText">
       Live chat:
      </span>
      <span class="message">
       Chat with an Expert
      </span>
     </span>
    </button>
   </div>
  </div>
  <script id="inert-script" src="https://service.force.com/embeddedservice/5.0/utils/inert.min.js" type="text/javascript">
  </script>
  <iframe id="rely-iframe-1" referrerpolicy="no-referrer-when-downgrade" src="https://api.retargetly.com/api?id=5061&amp;src=0&amp;il=0&amp;url=https%3A%2F%2Fwww.carrefour.com.br%2F&amp;ref=https%3A%2F%2Fwww.carrefour.com.br%2Falameda-servicos&amp;n=Carrefour%3A+As+melhores+promo%C3%A7%C3%B5es+para+voc%C3%AA+economizar&amp;md=O+Carrefour+tem+tudo+o+que+voc%C3%AA+precisa%21+As+melhores+promo%C3%A7%C3%B5es+em+eletrodom%C3%A9sticos%2C+TVs%2C+smartphones%2C+m%C3%B3veis%2C+supermercado+e+mais+sem+sair+de+casa.&amp;mk=&amp;utmz=&amp;limit_drop=&amp;userid=8d89ee52-46c7-4fa3-a8fe-fe3dcc9db729&amp;fp=7689e851-628a-4fad-899b-ebb50fe9e649&amp;gdpr_consent=null&amp;platform=Android&amp;fullVersionList=Chromium%2F140.0.7339.80%2C+Not%3DA%3FBrand%2F24.0.0.0%2C+Google+Chrome%2F140.0.7339.80" style="display: none;">
  </iframe>
  <script referrerpolicy="no-referrer-when-downgrade" src="https://api.retargetly.com/data?id=5061&amp;tags=dtm_token_dc%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=dtm_form_uid%3A507808262407638177&amp;tags=dtm_consent_dc%3AUNSPECIFIED&amp;tags=cmps_queried%3Atrue&amp;tags=dtm_token_ls%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=cachebuster%3AGTM-PZL6748-309-1757190668578&amp;tags=tcflag%3Atrue&amp;tags=dtmc_loc%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252F&amp;tags=dtm_token_assignment_type%3A1&amp;tags=dtm_consent_ls%3AUNSPECIFIED&amp;tags=cli_promo_id%3A1&amp;tags=dtm_cid%3A82946&amp;tags=dtm_fid%3A5594&amp;tags=dtmc_ref%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252Falameda-servicos&amp;tags=dtm_clear_tag%3Aall&amp;tags=dtm_zip_code%3A61700-973&amp;tags=dtm_paapi%3A1&amp;tags=data_object_type_code%3A0&amp;tags=dtm_user_dc%3Aiad&amp;tags=dtm_id_assgn_type%3A1&amp;tags=dtm_token_sc%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=dtm_state%3ACE&amp;tags=dtmc_coupons%3A%252522%252522&amp;tags=dtm_conv_curr%3ABRL&amp;tags=dtm_user_agent%3AMozilla%252F5.0%2B%2528Linux%253B%2BAndroid%2B6.0%253B%2BNexus%2B5%2BBuild%252FMRA58N%2529%2BAppleWebKit%252F537.36%2B%2528KHTML%252C%2Blike%2BGecko%2529%2BChrome%252F140.0.0.0%2BMobile%2BSafari%252F537.36&amp;tags=dtm_country_code%3ABR&amp;tags=dtmc_client_defined_country%3Abr&amp;tags=init_wl_code%3A3&amp;tags=dtm_consent_ss%3AUNSPECIFIED&amp;tags=ops_test_camp%3Afalse&amp;tags=dtmc_tms%3A4&amp;tags=dtm_dma_code%3A76121&amp;tags=dtm_cmagic%3A06c281&amp;tags=canonical_url%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252F&amp;tags=dtm_token_ss%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=init_ts%3A1757190669402&amp;tags=dtm_client_optout%3Afalse&amp;tags=dtmc_site_language%3Apt&amp;tags=wl_domains_key%3Awww.carrefour.com.br&amp;tags=dtmc_bypass_channel%3A%252522%252522&amp;tags=dtm_promo_id%3A1&amp;tags=dtm_cookies_enabled%3Atrue&amp;tags=dtm_items%3A%252522%252522&amp;tags=dtm_consent%3AUNSPECIFIED&amp;tags=js_ts%3A1757190668972&amp;tags=dtm_form_uid%3A507808262407638177&amp;tags=dtm_token_main%3AAQAHFOXx_5m3zAF3HTgfAQBFAwEBAQCYIbg56QEBAJghuKNO&amp;userid=8d89ee52-46c7-4fa3-a8fe-fe3dcc9db729&amp;sg=&amp;partnerSg=&amp;fp=7689e851-628a-4fad-899b-ebb50fe9e649&amp;platform=Android&amp;fullVersionList=Chromium%2F140.0.7339.80%2C+Not%3DA%3FBrand%2F24.0.0.0%2C+Google+Chrome%2F140.0.7339.80">
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](42);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](44);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](46);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](48);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](50);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](55);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   !function(d,g,e){d.TiktokAnalyticsObject=e;var a=d[e]=d[e]||[];a.methods="page track identify instances debug on off once ready alias group enableCookie disableCookie".split(" ");a.setAndDefer=function(b,c){b[c]=function(){b.push([c].concat(Array.prototype.slice.call(arguments,0)))}};for(d=0;d<a.methods.length;d++)a.setAndDefer(a,a.methods[d]);a.instance=function(b){b=a._i[b]||[];for(var c=0;c<a.methods.length;c++)a.setAndDefer(b,a.methods[c]);return b};a.load=function(b,c){var f="https://analytics.tiktok.com/i18n/pixel/events.js";
a._i=a._i||{};a._i[b]=[];a._i[b]._u=f;a._t=a._t||{};a._t[b]=+new Date;a._o=a._o||{};a._o[b]=c||{};c=document.createElement("script");c.type="text/javascript";c.async=!0;c.src=f+"?sdkid\x3d"+b+"\x26lib\x3d"+e;b=document.getElementsByTagName("script")[0];b.parentNode.insertBefore(c,b)};a.load("CH620V3C77UDT6H4LJFG");a.identify({sha256_email:google_tag_manager["rm"]["52123692"](69)||"",sha256_phone:google_tag_manager["rm"]["52123692"](70)||"",external_id:google_tag_manager["rm"]["52123692"](71)||""});a.page()}(window,document,"ttq");
  </script>
  <script charset="" id="" type="text/javascript">
   (rtbhEvents=window.rtbhEvents||[]).push({eventType:"placebo"},{eventType:"uid",id:google_tag_manager["rm"]["52123692"](72)});
  </script>
  <script charset="" id="gtm-__utmzz-cookie-replicator" type="text/javascript">
   (function(h){function y(a){var b=["source","medium","campaign","term","content"];b=new RegExp("(utm_("+b.join("|")+"))\x3d.*?([^\x26#]*|$)","gi");b=a.match(b);var d;if(b){var e={};var p=b.length;for(d=0;d<p;d++)(a=b[d].split("\x3d"))&&(e[a[0]]=a[1])}else a.match(/((d|g)clid)=.*?([^&#]*|$)/g)&&(e={utm_source:"google",utm_medium:"cpc"});return e}function z(a){if(a){var b={"daum.net":{p:"q",n:"daum"},"eniro.se":{p:"search_word",n:"eniro "},"naver.com":{p:"query",n:"naver "},"yahoo.com":{p:"p",n:"yahoo"},
"msn.com":{p:"q",n:"msn"},"bing.com":{p:"q",n:"live"},"aol.com":{p:"q",n:"aol"},"lycos.com":{p:"q",n:"lycos"},"ask.com":{p:"q",n:"ask"},"altavista.com":{p:"q",n:"altavista"},"search.netscape.com":{p:"query",n:"netscape"},"cnn.com":{p:"query",n:"cnn"},"about.com":{p:"terms",n:"about"},"mamma.com":{p:"query",n:"mama"},"alltheweb.com":{p:"q",n:"alltheweb"},"voila.fr":{p:"rdata",n:"voila"},"search.virgilio.it":{p:"qs",n:"virgilio"},"baidu.com":{p:"wd",n:"baidu"},"alice.com":{p:"qs",n:"alice"},"yandex.com":{p:"text",
n:"yandex"},"najdi.org.mk":{p:"q",n:"najdi"},"seznam.cz":{p:"q",n:"seznam"},"search.com":{p:"q",n:"search"},"wp.pl":{p:"szukaj ",n:"wirtulana polska"},"online.onetcenter.org":{p:"qt",n:"o*net"},"szukacz.pl":{p:"q",n:"szukacz"},"yam.com":{p:"k",n:"yam"},"pchome.com":{p:"q",n:"pchome"},"kvasir.no":{p:"q",n:"kvasir"},"sesam.no":{p:"q",n:"sesam"},"ozu.es":{p:"q",n:"ozu "},"terra.com":{p:"query",n:"terra"},"mynet.com":{p:"q",n:"mynet"},"ekolay.net":{p:"q",n:"ekolay"},"rambler.ru":{p:"words",n:"rambler"},
google:{p:"q",n:"google"}},d=h.createElement("a"),e={};d.href=a;-1<d.hostname.indexOf("google")&&(n="google");b[n]?(a=b[n],a=new RegExp(a.p+"\x3d.*?([^\x26#]*|$)","gi"),d=d.search.match(a),e.source="SEO",e.medium="organic",e.term=(d?d[0].split("\x3d")[1]:"")||"(not provided)"):n!==q&&(e.source=d.hostname,e.medium="referral");return e}}function w(a,b,d,e,p){a=a+"\x3d"+b+";";d&&(a+="Expires\x3d"+d.toGMTString()+";");e&&(a+="Path\x3d"+e+";");p&&(a+="Domain\x3d"+p+";");h.cookie=a}function t(a){var b=
"; "+h.cookie;a=b.split("; "+a+"\x3d");if(1<a.length)return a.pop().split(";")[0]}function x(a){if(a){var b=h.createElement("a");b.href=a;try{return b.hostname.match(/[^.]*\.[^.]{2,3}(?:\.[^.]{2,3})?$/)[0]}catch(d){}}}var r=h.referrer,f={utmcsr:"direct",utmcmd:"direct",utmccn:"not set"},u=h.location.hostname,q=x(u),n=x(h.referrer),m=t("__utmzzses");u=0;var c=h.location.search.replace("?",""),l=h.location.hash.replace("#","");c=y(c+"#"+l);var g=z(r);l=t("__utmz")||t("__utmzz");r=[];var v={utm_source:"utmcsr",
utm_medium:"utmcmd",utm_campaign:"utmccn",utm_content:"utmcct",utm_term:"utmctr",gclid:"utmgclid",dclid:"utmdclid"},k;m&&n===q&&(g=c=null);if(c&&(c.utm_source||c.gclid||c.dclid)){for(k in c)"undefined"!==typeof c[k]&&(m=v[k],f[m]=c[k]);if(c.gclid&&c.utm_source)parseGoogleParamsSource(c);else if(c.gclid||c.dclid)f.utmcsr="google",f.utmcmd=f.utmgclid?"cpc":"cpm"}else if(g)f.utmcsr=g.source,f.utmcmd=g.medium,g.term&&(f.utmctr=g.term);else if(l)for(f={},l=l.split("|"),v=l.length,g=0;g<v;g++)m=l[g].split("\x3d"),
c=m[0].split(".").pop(),f[c]=m[1];for(k in f)"undefined"!==typeof f[k]&&r.push(k+"\x3d"+f[k]);w("__utmzz",r.join("|"),u,"/",q);w("__utmzzses",1,null,"/",q)})(document);
  </script>
  <script charset="" id="xcntmyAsync" type="text/javascript">
   (function(){var a=document.createElement("script");escape(document.referrer);a.async=!0;a.src=(document.location.protocol==="https:"?"https:":"http:")+"//x.cnt.my/async/track/?r\x3d"+Math.random();var b=document.getElementById("xcntmyAsync");b.parentNode.insertBefore(a,b)})();
  </script>
  <script charset="" id="" type="text/javascript">
   var keyValuePairs=location.search.slice(1).split("\x26"),retorno="",d=new Date,dias=1;d.setTime(d.getTime()+dias*24*60*60*1E3);var expires="expires\x3d"+d.toGMTString();
keyValuePairs.forEach(function(a){a=a.split("\x3d");a[0]=="click_id"&&(document.cookie="clickCityAdsIDShopping\x3d"+a[1]+"; "+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="utm_source"&&(document.cookie="origem\x3d"+a[1]+"; "+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="gclid"&&(document.cookie="origem\x3dadwords;"+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="utm_content"&&(document.cookie="loja\x3dadwords;"+expires+";domain\x3d.carrefour.com.br;path\x3d/")});
  </script>
  <img aria-hidden="true" src="https://smartbmc.com.br/i/17665/prod/undefined" style="height: 0px !important; width: 0px !important; visibility: hidden !important; display: inherit !important; margin: 0px !important; border: 0px !important; padding: 0px !important;"/>
  <img height="0" id="xcnt-img-0.06551599353322868" src="//x.cnt.my/px/?r=0.07856171714698135&amp;dom=www.carrefour.com.br&amp;tz=180&amp;sw=625&amp;sh=494&amp;ow=625&amp;oh=494&amp;iw=625&amp;ih=494&amp;scd=24&amp;url=https%3A%2F%2Fwww.carrefour.com.br%2Fcolecao%2F10671%3Fmap%3DproductClusterIds%26order%3D%23crfimt%3Dhome%7Cshop%7Crotativo%7Csinal-verde_Linha%2520branca%2520_4p_05-09-a-07-09%7C1&amp;ref=https%3A%2F%2Fwww.carrefour.com.br%2Falameda-servicos" style="display: none !important; width: 0px !important; height: 0px !important;" width="0"/>
  <img frameborder="0" height="1" scrolling="no" src="https://sync.inmobi.com/setuid?bidderID=16&amp;dspUserId=zq1knqbeK-BvXIWBxwfK3IQdIAAj2aF3Yn3e3pCLtpw" style="display:none" width="1"/>
  <script referrerpolicy="no-referrer-when-downgrade" src="https://api.retargetly.com/data?id=5061&amp;tags=dtm_token_dc%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=dtm_form_uid%3A156808262449446280&amp;tags=dtm_consent_dc%3AUNSPECIFIED&amp;tags=cmps_queried%3Atrue&amp;tags=dtm_token_ls%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=cachebuster%3AGTM-PZL6748-309-1757191060167&amp;tags=tcflag%3Atrue&amp;tags=dtmc_loc%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252Fcolecao%252F10671%253Fmap%253DproductClusterIds%2526order%253D%2523crfimt%253Dhome%257Cshop%257Crotativo%257Csinal-verde_Linha%252520branca%252520_4p_05-09-a-07-09%257C1&amp;tags=dtm_token_assignment_type%3A1&amp;tags=dtm_consent_ls%3AUNSPECIFIED&amp;tags=dtm_cid%3A82946&amp;tags=dtm_fid%3A5594&amp;tags=dtmc_ref%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252Falameda-servicos&amp;tags=dtm_clear_tag%3Aall&amp;tags=dtm_zip_code%3A61700-973&amp;tags=dtm_paapi%3A1&amp;tags=data_object_type_code%3A0&amp;tags=dtm_user_dc%3Aric&amp;tags=dtm_id_assgn_type%3A1&amp;tags=dtm_token_sc%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=dtm_state%3ACE&amp;tags=dtmc_coupons%3A%252522%252522&amp;tags=dtm_conv_curr%3ABRL&amp;tags=dtm_user_agent%3AMozilla%252F5.0%2B%2528Linux%253B%2BAndroid%2B6.0%253B%2BNexus%2B5%2BBuild%252FMRA58N%2529%2BAppleWebKit%252F537.36%2B%2528KHTML%252C%2Blike%2BGecko%2529%2BChrome%252F140.0.0.0%2BMobile%2BSafari%252F537.36&amp;tags=dtm_country_code%3ABR&amp;tags=dtmc_client_defined_country%3Abr&amp;tags=init_wl_code%3A3&amp;tags=dtm_consent_ss%3AUNSPECIFIED&amp;tags=ops_test_camp%3Afalse&amp;tags=dtmc_tms%3A4&amp;tags=dtm_dma_code%3A76121&amp;tags=dtm_cmagic%3A06c281&amp;tags=canonical_url%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252Fcolecao%252F10671&amp;tags=dtm_token_ss%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=init_ts%3A1757191061010&amp;tags=dtm_client_optout%3Afalse&amp;tags=dtmc_site_language%3Apt&amp;tags=wl_domains_key%3Awww.carrefour.com.br&amp;tags=dtmc_bypass_channel%3A%252522%252522&amp;tags=dtm_cookies_enabled%3Atrue&amp;tags=dtm_items%3A%252522%252522&amp;tags=dtm_consent%3AUNSPECIFIED&amp;tags=js_ts%3A1757191060532&amp;tags=dtm_form_uid%3A156808262449446280&amp;tags=dtm_token_main%3AAQAHFOXx_5m3zAF3HTgfAQBFAwEBAQCYIbg56QEBAJghuMRL&amp;userid=8d89ee52-46c7-4fa3-a8fe-fe3dcc9db729&amp;sg=&amp;partnerSg=&amp;fp=7689e851-628a-4fad-899b-ebb50fe9e649&amp;platform=Android&amp;fullVersionList=Chromium%2F140.0.7339.80%2C+Not%3DA%3FBrand%2F24.0.0.0%2C+Google+Chrome%2F140.0.7339.80">
  </script>
  <script charset="" id="" type="text/javascript">
   !function(d,g,e){d.TiktokAnalyticsObject=e;var a=d[e]=d[e]||[];a.methods="page track identify instances debug on off once ready alias group enableCookie disableCookie".split(" ");a.setAndDefer=function(b,c){b[c]=function(){b.push([c].concat(Array.prototype.slice.call(arguments,0)))}};for(d=0;d<a.methods.length;d++)a.setAndDefer(a,a.methods[d]);a.instance=function(b){b=a._i[b]||[];for(var c=0;c<a.methods.length;c++)a.setAndDefer(b,a.methods[c]);return b};a.load=function(b,c){var f="https://analytics.tiktok.com/i18n/pixel/events.js";
a._i=a._i||{};a._i[b]=[];a._i[b]._u=f;a._t=a._t||{};a._t[b]=+new Date;a._o=a._o||{};a._o[b]=c||{};c=document.createElement("script");c.type="text/javascript";c.async=!0;c.src=f+"?sdkid\x3d"+b+"\x26lib\x3d"+e;b=document.getElementsByTagName("script")[0];b.parentNode.insertBefore(c,b)};a.load("CH620V3C77UDT6H4LJFG");a.identify({sha256_email:google_tag_manager["rm"]["52123692"](85)||"",sha256_phone:google_tag_manager["rm"]["52123692"](86)||"",external_id:google_tag_manager["rm"]["52123692"](87)||""});a.page()}(window,document,"ttq");
  </script>
  <script charset="" id="" type="text/javascript">
   (rtbhEvents=window.rtbhEvents||[]).push({eventType:"home"},{eventType:"uid",id:google_tag_manager["rm"]["52123692"](88)});
  </script>
  <script charset="" id="gtm-__utmzz-cookie-replicator" type="text/javascript">
   (function(h){function y(a){var b=["source","medium","campaign","term","content"];b=new RegExp("(utm_("+b.join("|")+"))\x3d.*?([^\x26#]*|$)","gi");b=a.match(b);var d;if(b){var e={};var p=b.length;for(d=0;d<p;d++)(a=b[d].split("\x3d"))&&(e[a[0]]=a[1])}else a.match(/((d|g)clid)=.*?([^&#]*|$)/g)&&(e={utm_source:"google",utm_medium:"cpc"});return e}function z(a){if(a){var b={"daum.net":{p:"q",n:"daum"},"eniro.se":{p:"search_word",n:"eniro "},"naver.com":{p:"query",n:"naver "},"yahoo.com":{p:"p",n:"yahoo"},
"msn.com":{p:"q",n:"msn"},"bing.com":{p:"q",n:"live"},"aol.com":{p:"q",n:"aol"},"lycos.com":{p:"q",n:"lycos"},"ask.com":{p:"q",n:"ask"},"altavista.com":{p:"q",n:"altavista"},"search.netscape.com":{p:"query",n:"netscape"},"cnn.com":{p:"query",n:"cnn"},"about.com":{p:"terms",n:"about"},"mamma.com":{p:"query",n:"mama"},"alltheweb.com":{p:"q",n:"alltheweb"},"voila.fr":{p:"rdata",n:"voila"},"search.virgilio.it":{p:"qs",n:"virgilio"},"baidu.com":{p:"wd",n:"baidu"},"alice.com":{p:"qs",n:"alice"},"yandex.com":{p:"text",
n:"yandex"},"najdi.org.mk":{p:"q",n:"najdi"},"seznam.cz":{p:"q",n:"seznam"},"search.com":{p:"q",n:"search"},"wp.pl":{p:"szukaj ",n:"wirtulana polska"},"online.onetcenter.org":{p:"qt",n:"o*net"},"szukacz.pl":{p:"q",n:"szukacz"},"yam.com":{p:"k",n:"yam"},"pchome.com":{p:"q",n:"pchome"},"kvasir.no":{p:"q",n:"kvasir"},"sesam.no":{p:"q",n:"sesam"},"ozu.es":{p:"q",n:"ozu "},"terra.com":{p:"query",n:"terra"},"mynet.com":{p:"q",n:"mynet"},"ekolay.net":{p:"q",n:"ekolay"},"rambler.ru":{p:"words",n:"rambler"},
google:{p:"q",n:"google"}},d=h.createElement("a"),e={};d.href=a;-1<d.hostname.indexOf("google")&&(n="google");b[n]?(a=b[n],a=new RegExp(a.p+"\x3d.*?([^\x26#]*|$)","gi"),d=d.search.match(a),e.source="SEO",e.medium="organic",e.term=(d?d[0].split("\x3d")[1]:"")||"(not provided)"):n!==q&&(e.source=d.hostname,e.medium="referral");return e}}function w(a,b,d,e,p){a=a+"\x3d"+b+";";d&&(a+="Expires\x3d"+d.toGMTString()+";");e&&(a+="Path\x3d"+e+";");p&&(a+="Domain\x3d"+p+";");h.cookie=a}function t(a){var b=
"; "+h.cookie;a=b.split("; "+a+"\x3d");if(1<a.length)return a.pop().split(";")[0]}function x(a){if(a){var b=h.createElement("a");b.href=a;try{return b.hostname.match(/[^.]*\.[^.]{2,3}(?:\.[^.]{2,3})?$/)[0]}catch(d){}}}var r=h.referrer,f={utmcsr:"direct",utmcmd:"direct",utmccn:"not set"},u=h.location.hostname,q=x(u),n=x(h.referrer),m=t("__utmzzses");u=0;var c=h.location.search.replace("?",""),l=h.location.hash.replace("#","");c=y(c+"#"+l);var g=z(r);l=t("__utmz")||t("__utmzz");r=[];var v={utm_source:"utmcsr",
utm_medium:"utmcmd",utm_campaign:"utmccn",utm_content:"utmcct",utm_term:"utmctr",gclid:"utmgclid",dclid:"utmdclid"},k;m&&n===q&&(g=c=null);if(c&&(c.utm_source||c.gclid||c.dclid)){for(k in c)"undefined"!==typeof c[k]&&(m=v[k],f[m]=c[k]);if(c.gclid&&c.utm_source)parseGoogleParamsSource(c);else if(c.gclid||c.dclid)f.utmcsr="google",f.utmcmd=f.utmgclid?"cpc":"cpm"}else if(g)f.utmcsr=g.source,f.utmcmd=g.medium,g.term&&(f.utmctr=g.term);else if(l)for(f={},l=l.split("|"),v=l.length,g=0;g<v;g++)m=l[g].split("\x3d"),
c=m[0].split(".").pop(),f[c]=m[1];for(k in f)"undefined"!==typeof f[k]&&r.push(k+"\x3d"+f[k]);w("__utmzz",r.join("|"),u,"/",q);w("__utmzzses",1,null,"/",q)})(document);
  </script>
  <script charset="" id="xcntmyAsync" type="text/javascript">
   (function(){var a=document.createElement("script");escape(document.referrer);a.async=!0;a.src=(document.location.protocol==="https:"?"https:":"http:")+"//x.cnt.my/async/track/?r\x3d"+Math.random();var b=document.getElementById("xcntmyAsync");b.parentNode.insertBefore(a,b)})();
  </script>
  <script charset="" id="" type="text/javascript">
   var keyValuePairs=location.search.slice(1).split("\x26"),retorno="",d=new Date,dias=1;d.setTime(d.getTime()+dias*24*60*60*1E3);var expires="expires\x3d"+d.toGMTString();
keyValuePairs.forEach(function(a){a=a.split("\x3d");a[0]=="click_id"&&(document.cookie="clickCityAdsIDShopping\x3d"+a[1]+"; "+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="utm_source"&&(document.cookie="origem\x3d"+a[1]+"; "+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="gclid"&&(document.cookie="origem\x3dadwords;"+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="utm_content"&&(document.cookie="loja\x3dadwords;"+expires+";domain\x3d.carrefour.com.br;path\x3d/")});
  </script>
  <img aria-hidden="true" src="https://smartbmc.com.br/i/17665/prod/undefined" style="height: 0px !important; width: 0px !important; visibility: hidden !important; display: inherit !important; margin: 0px !important; border: 0px !important; padding: 0px !important;"/>
  <img height="0" id="xcnt-img-0.2555838546797732" src="//x.cnt.my/px/?r=0.5017683919960191&amp;dom=www.carrefour.com.br&amp;tz=180&amp;sw=625&amp;sh=494&amp;ow=625&amp;oh=494&amp;iw=625&amp;ih=494&amp;scd=24&amp;url=https%3A%2F%2Fwww.carrefour.com.br%2F&amp;ref=https%3A%2F%2Fwww.carrefour.com.br%2Falameda-servicos" style="display: none !important; width: 0px !important; height: 0px !important;" width="0"/>
  <img frameborder="0" height="1" scrolling="no" src="https://usersync-america.rtblab.net/dsptosync?groupname=rtbhouse&amp;uid=zq1knqbeK-BvXIWBxwfK3IQdIAAj2aF3Yn3e3pCLtpw" style="display:none" width="1"/>
  <script referrerpolicy="no-referrer-when-downgrade" src="https://api.retargetly.com/data?id=5061&amp;tags=dtm_token_dc%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=dtm_form_uid%3A483308262516004566&amp;tags=dtm_consent_dc%3AUNSPECIFIED&amp;tags=cmps_queried%3Atrue&amp;tags=dtm_token_ls%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=cachebuster%3AGTM-PZL6748-309-1757191064944&amp;tags=tcflag%3Atrue&amp;tags=dtmc_loc%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252F&amp;tags=dtm_token_assignment_type%3A1&amp;tags=dtm_consent_ls%3AUNSPECIFIED&amp;tags=cli_promo_id%3A1&amp;tags=dtm_cid%3A82946&amp;tags=dtm_fid%3A5594&amp;tags=dtmc_ref%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252Falameda-servicos&amp;tags=dtm_clear_tag%3Aall&amp;tags=dtm_zip_code%3A61700-973&amp;tags=dtm_paapi%3A1&amp;tags=data_object_type_code%3A0&amp;tags=dtm_user_dc%3Aiad&amp;tags=dtm_id_assgn_type%3A1&amp;tags=dtm_token_sc%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=dtm_state%3ACE&amp;tags=dtmc_coupons%3A%252522%252522&amp;tags=dtm_conv_curr%3ABRL&amp;tags=dtm_user_agent%3AMozilla%252F5.0%2B%2528Linux%253B%2BAndroid%2B6.0%253B%2BNexus%2B5%2BBuild%252FMRA58N%2529%2BAppleWebKit%252F537.36%2B%2528KHTML%252C%2Blike%2BGecko%2529%2BChrome%252F140.0.0.0%2BMobile%2BSafari%252F537.36&amp;tags=dtm_country_code%3ABR&amp;tags=dtmc_client_defined_country%3Abr&amp;tags=init_wl_code%3A3&amp;tags=dtm_consent_ss%3AUNSPECIFIED&amp;tags=ops_test_camp%3Afalse&amp;tags=dtmc_tms%3A4&amp;tags=dtm_dma_code%3A76121&amp;tags=dtm_cmagic%3A06c281&amp;tags=canonical_url%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252F&amp;tags=dtm_token_ss%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=init_ts%3A1757191065713&amp;tags=dtm_client_optout%3Afalse&amp;tags=dtmc_site_language%3Apt&amp;tags=wl_domains_key%3Awww.carrefour.com.br&amp;tags=dtmc_bypass_channel%3A%252522%252522&amp;tags=dtm_promo_id%3A1&amp;tags=dtm_cookies_enabled%3Atrue&amp;tags=dtm_items%3A%252522%252522&amp;tags=dtm_consent%3AUNSPECIFIED&amp;tags=js_ts%3A1757191065289&amp;tags=dtm_form_uid%3A483308262516004566&amp;tags=dtm_token_main%3AAQAHFOXx_5m3zAF3HTgfAQBFAwEBAQCYIbg56QEBAJghvsFS&amp;userid=8d89ee52-46c7-4fa3-a8fe-fe3dcc9db729&amp;sg=&amp;partnerSg=&amp;fp=7689e851-628a-4fad-899b-ebb50fe9e649&amp;platform=Android&amp;fullVersionList=Chromium%2F140.0.7339.80%2C+Not%3DA%3FBrand%2F24.0.0.0%2C+Google+Chrome%2F140.0.7339.80">
  </script>
  <script charset="" id="" type="text/javascript">
   !function(d,g,e){d.TiktokAnalyticsObject=e;var a=d[e]=d[e]||[];a.methods="page track identify instances debug on off once ready alias group enableCookie disableCookie".split(" ");a.setAndDefer=function(b,c){b[c]=function(){b.push([c].concat(Array.prototype.slice.call(arguments,0)))}};for(d=0;d<a.methods.length;d++)a.setAndDefer(a,a.methods[d]);a.instance=function(b){b=a._i[b]||[];for(var c=0;c<a.methods.length;c++)a.setAndDefer(b,a.methods[c]);return b};a.load=function(b,c){var f="https://analytics.tiktok.com/i18n/pixel/events.js";
a._i=a._i||{};a._i[b]=[];a._i[b]._u=f;a._t=a._t||{};a._t[b]=+new Date;a._o=a._o||{};a._o[b]=c||{};c=document.createElement("script");c.type="text/javascript";c.async=!0;c.src=f+"?sdkid\x3d"+b+"\x26lib\x3d"+e;b=document.getElementsByTagName("script")[0];b.parentNode.insertBefore(c,b)};a.load("CH620V3C77UDT6H4LJFG");a.identify({sha256_email:google_tag_manager["rm"]["52123692"](107)||"",sha256_phone:google_tag_manager["rm"]["52123692"](108)||"",external_id:google_tag_manager["rm"]["52123692"](109)||""});a.page()}(window,document,"ttq");
  </script>
  <script charset="" id="gtm-__utmzz-cookie-replicator" type="text/javascript">
   (function(h){function y(a){var b=["source","medium","campaign","term","content"];b=new RegExp("(utm_("+b.join("|")+"))\x3d.*?([^\x26#]*|$)","gi");b=a.match(b);var d;if(b){var e={};var p=b.length;for(d=0;d<p;d++)(a=b[d].split("\x3d"))&&(e[a[0]]=a[1])}else a.match(/((d|g)clid)=.*?([^&#]*|$)/g)&&(e={utm_source:"google",utm_medium:"cpc"});return e}function z(a){if(a){var b={"daum.net":{p:"q",n:"daum"},"eniro.se":{p:"search_word",n:"eniro "},"naver.com":{p:"query",n:"naver "},"yahoo.com":{p:"p",n:"yahoo"},
"msn.com":{p:"q",n:"msn"},"bing.com":{p:"q",n:"live"},"aol.com":{p:"q",n:"aol"},"lycos.com":{p:"q",n:"lycos"},"ask.com":{p:"q",n:"ask"},"altavista.com":{p:"q",n:"altavista"},"search.netscape.com":{p:"query",n:"netscape"},"cnn.com":{p:"query",n:"cnn"},"about.com":{p:"terms",n:"about"},"mamma.com":{p:"query",n:"mama"},"alltheweb.com":{p:"q",n:"alltheweb"},"voila.fr":{p:"rdata",n:"voila"},"search.virgilio.it":{p:"qs",n:"virgilio"},"baidu.com":{p:"wd",n:"baidu"},"alice.com":{p:"qs",n:"alice"},"yandex.com":{p:"text",
n:"yandex"},"najdi.org.mk":{p:"q",n:"najdi"},"seznam.cz":{p:"q",n:"seznam"},"search.com":{p:"q",n:"search"},"wp.pl":{p:"szukaj ",n:"wirtulana polska"},"online.onetcenter.org":{p:"qt",n:"o*net"},"szukacz.pl":{p:"q",n:"szukacz"},"yam.com":{p:"k",n:"yam"},"pchome.com":{p:"q",n:"pchome"},"kvasir.no":{p:"q",n:"kvasir"},"sesam.no":{p:"q",n:"sesam"},"ozu.es":{p:"q",n:"ozu "},"terra.com":{p:"query",n:"terra"},"mynet.com":{p:"q",n:"mynet"},"ekolay.net":{p:"q",n:"ekolay"},"rambler.ru":{p:"words",n:"rambler"},
google:{p:"q",n:"google"}},d=h.createElement("a"),e={};d.href=a;-1<d.hostname.indexOf("google")&&(n="google");b[n]?(a=b[n],a=new RegExp(a.p+"\x3d.*?([^\x26#]*|$)","gi"),d=d.search.match(a),e.source="SEO",e.medium="organic",e.term=(d?d[0].split("\x3d")[1]:"")||"(not provided)"):n!==q&&(e.source=d.hostname,e.medium="referral");return e}}function w(a,b,d,e,p){a=a+"\x3d"+b+";";d&&(a+="Expires\x3d"+d.toGMTString()+";");e&&(a+="Path\x3d"+e+";");p&&(a+="Domain\x3d"+p+";");h.cookie=a}function t(a){var b=
"; "+h.cookie;a=b.split("; "+a+"\x3d");if(1<a.length)return a.pop().split(";")[0]}function x(a){if(a){var b=h.createElement("a");b.href=a;try{return b.hostname.match(/[^.]*\.[^.]{2,3}(?:\.[^.]{2,3})?$/)[0]}catch(d){}}}var r=h.referrer,f={utmcsr:"direct",utmcmd:"direct",utmccn:"not set"},u=h.location.hostname,q=x(u),n=x(h.referrer),m=t("__utmzzses");u=0;var c=h.location.search.replace("?",""),l=h.location.hash.replace("#","");c=y(c+"#"+l);var g=z(r);l=t("__utmz")||t("__utmzz");r=[];var v={utm_source:"utmcsr",
utm_medium:"utmcmd",utm_campaign:"utmccn",utm_content:"utmcct",utm_term:"utmctr",gclid:"utmgclid",dclid:"utmdclid"},k;m&&n===q&&(g=c=null);if(c&&(c.utm_source||c.gclid||c.dclid)){for(k in c)"undefined"!==typeof c[k]&&(m=v[k],f[m]=c[k]);if(c.gclid&&c.utm_source)parseGoogleParamsSource(c);else if(c.gclid||c.dclid)f.utmcsr="google",f.utmcmd=f.utmgclid?"cpc":"cpm"}else if(g)f.utmcsr=g.source,f.utmcmd=g.medium,g.term&&(f.utmctr=g.term);else if(l)for(f={},l=l.split("|"),v=l.length,g=0;g<v;g++)m=l[g].split("\x3d"),
c=m[0].split(".").pop(),f[c]=m[1];for(k in f)"undefined"!==typeof f[k]&&r.push(k+"\x3d"+f[k]);w("__utmzz",r.join("|"),u,"/",q);w("__utmzzses",1,null,"/",q)})(document);
  </script>
  <script charset="" id="xcntmyAsync" type="text/javascript">
   (function(){var a=document.createElement("script");escape(document.referrer);a.async=!0;a.src=(document.location.protocol==="https:"?"https:":"http:")+"//x.cnt.my/async/track/?r\x3d"+Math.random();var b=document.getElementById("xcntmyAsync");b.parentNode.insertBefore(a,b)})();
  </script>
  <script charset="" id="" type="text/javascript">
   var keyValuePairs=location.search.slice(1).split("\x26"),retorno="",d=new Date,dias=1;d.setTime(d.getTime()+dias*24*60*60*1E3);var expires="expires\x3d"+d.toGMTString();
keyValuePairs.forEach(function(a){a=a.split("\x3d");a[0]=="click_id"&&(document.cookie="clickCityAdsIDShopping\x3d"+a[1]+"; "+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="utm_source"&&(document.cookie="origem\x3d"+a[1]+"; "+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="gclid"&&(document.cookie="origem\x3dadwords;"+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="utm_content"&&(document.cookie="loja\x3dadwords;"+expires+";domain\x3d.carrefour.com.br;path\x3d/")});
  </script>
  <img aria-hidden="true" src="https://smartbmc.com.br/i/17665/prod/undefined" style="height: 0px !important; width: 0px !important; visibility: hidden !important; display: inherit !important; margin: 0px !important; border: 0px !important; padding: 0px !important;"/>
  <img height="0" id="xcnt-img-0.979222129886593" src="//x.cnt.my/px/?r=0.3819404115575401&amp;dom=www.carrefour.com.br&amp;tz=180&amp;sw=625&amp;sh=494&amp;ow=625&amp;oh=494&amp;iw=625&amp;ih=494&amp;scd=24&amp;url=https%3A%2F%2Fwww.carrefour.com.br%2Fcolecao%2F28228%3Fmap%3DproductClusterIds%26order%3DOrderByTopSaleDESC%23crfimt%3Dhome%7Cshop%7Crotativo%7Csinal-verde_Inform%25C3%25A1tica_4p_05-09-a-07-09%7C2&amp;ref=https%3A%2F%2Fwww.carrefour.com.br%2Falameda-servicos" style="display: none !important; width: 0px !important; height: 0px !important;" width="0"/>
  <script referrerpolicy="no-referrer-when-downgrade" src="https://api.retargetly.com/data?id=5061&amp;tags=dtm_token_dc%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=dtm_form_uid%3A156808262449449095&amp;tags=dtm_consent_dc%3AUNSPECIFIED&amp;tags=cmps_queried%3Atrue&amp;tags=dtm_token_ls%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=cachebuster%3AGTM-PZL6748-309-1757191078127&amp;tags=tcflag%3Atrue&amp;tags=dtmc_loc%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252Fcolecao%252F28228%253Fmap%253DproductClusterIds%2526order%253DOrderByTopSaleDESC%2523crfimt%253Dhome%257Cshop%257Crotativo%257Csinal-verde_Inform%2525C3%2525A1tica_4p_05-09-a-07-09%257C2&amp;tags=dtm_token_assignment_type%3A1&amp;tags=dtm_consent_ls%3AUNSPECIFIED&amp;tags=dtm_cid%3A82946&amp;tags=dtm_fid%3A5594&amp;tags=dtmc_ref%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252Falameda-servicos&amp;tags=dtm_clear_tag%3Aall&amp;tags=dtm_zip_code%3A61700-973&amp;tags=dtm_paapi%3A1&amp;tags=data_object_type_code%3A0&amp;tags=dtm_user_dc%3Aric&amp;tags=dtm_id_assgn_type%3A1&amp;tags=dtm_token_sc%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=dtm_state%3ACE&amp;tags=dtmc_coupons%3A%252522%252522&amp;tags=dtm_conv_curr%3ABRL&amp;tags=dtm_user_agent%3AMozilla%252F5.0%2B%2528Linux%253B%2BAndroid%2B6.0%253B%2BNexus%2B5%2BBuild%252FMRA58N%2529%2BAppleWebKit%252F537.36%2B%2528KHTML%252C%2Blike%2BGecko%2529%2BChrome%252F140.0.0.0%2BMobile%2BSafari%252F537.36&amp;tags=dtm_country_code%3ABR&amp;tags=dtmc_client_defined_country%3Abr&amp;tags=init_wl_code%3A3&amp;tags=dtm_consent_ss%3AUNSPECIFIED&amp;tags=ops_test_camp%3Afalse&amp;tags=dtmc_tms%3A4&amp;tags=dtm_dma_code%3A76121&amp;tags=dtm_cmagic%3A06c281&amp;tags=canonical_url%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252Fcolecao%252F28228&amp;tags=dtm_token_ss%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=init_ts%3A1757191078872&amp;tags=dtm_client_optout%3Afalse&amp;tags=dtmc_site_language%3Apt&amp;tags=wl_domains_key%3Awww.carrefour.com.br&amp;tags=dtmc_bypass_channel%3A%252522%252522&amp;tags=dtm_cookies_enabled%3Atrue&amp;tags=dtm_items%3A%252522%252522&amp;tags=dtm_consent%3AUNSPECIFIED&amp;tags=js_ts%3A1757191078385&amp;tags=dtm_form_uid%3A156808262449449095&amp;tags=dtm_token_main%3AAQAHFOXx_5m3zAF3HTgfAQBFAwEBAQCYIbg56QEBAJghvtCT&amp;userid=8d89ee52-46c7-4fa3-a8fe-fe3dcc9db729&amp;sg=&amp;partnerSg=&amp;fp=7689e851-628a-4fad-899b-ebb50fe9e649&amp;platform=Android&amp;fullVersionList=Chromium%2F140.0.7339.80%2C+Not%3DA%3FBrand%2F24.0.0.0%2C+Google+Chrome%2F140.0.7339.80">
  </script>
  <script charset="" id="" type="text/javascript">
   !function(d,g,e){d.TiktokAnalyticsObject=e;var a=d[e]=d[e]||[];a.methods="page track identify instances debug on off once ready alias group enableCookie disableCookie".split(" ");a.setAndDefer=function(b,c){b[c]=function(){b.push([c].concat(Array.prototype.slice.call(arguments,0)))}};for(d=0;d<a.methods.length;d++)a.setAndDefer(a,a.methods[d]);a.instance=function(b){b=a._i[b]||[];for(var c=0;c<a.methods.length;c++)a.setAndDefer(b,a.methods[c]);return b};a.load=function(b,c){var f="https://analytics.tiktok.com/i18n/pixel/events.js";
a._i=a._i||{};a._i[b]=[];a._i[b]._u=f;a._t=a._t||{};a._t[b]=+new Date;a._o=a._o||{};a._o[b]=c||{};c=document.createElement("script");c.type="text/javascript";c.async=!0;c.src=f+"?sdkid\x3d"+b+"\x26lib\x3d"+e;b=document.getElementsByTagName("script")[0];b.parentNode.insertBefore(c,b)};a.load("CH620V3C77UDT6H4LJFG");a.identify({sha256_email:google_tag_manager["rm"]["52123692"](122)||"",sha256_phone:google_tag_manager["rm"]["52123692"](123)||"",external_id:google_tag_manager["rm"]["52123692"](124)||""});a.page()}(window,document,"ttq");
  </script>
  <script charset="" id="" type="text/javascript">
   (rtbhEvents=window.rtbhEvents||[]).push({eventType:"home"},{eventType:"uid",id:google_tag_manager["rm"]["52123692"](125)});
  </script>
  <script charset="" id="gtm-__utmzz-cookie-replicator" type="text/javascript">
   (function(h){function y(a){var b=["source","medium","campaign","term","content"];b=new RegExp("(utm_("+b.join("|")+"))\x3d.*?([^\x26#]*|$)","gi");b=a.match(b);var d;if(b){var e={};var p=b.length;for(d=0;d<p;d++)(a=b[d].split("\x3d"))&&(e[a[0]]=a[1])}else a.match(/((d|g)clid)=.*?([^&#]*|$)/g)&&(e={utm_source:"google",utm_medium:"cpc"});return e}function z(a){if(a){var b={"daum.net":{p:"q",n:"daum"},"eniro.se":{p:"search_word",n:"eniro "},"naver.com":{p:"query",n:"naver "},"yahoo.com":{p:"p",n:"yahoo"},
"msn.com":{p:"q",n:"msn"},"bing.com":{p:"q",n:"live"},"aol.com":{p:"q",n:"aol"},"lycos.com":{p:"q",n:"lycos"},"ask.com":{p:"q",n:"ask"},"altavista.com":{p:"q",n:"altavista"},"search.netscape.com":{p:"query",n:"netscape"},"cnn.com":{p:"query",n:"cnn"},"about.com":{p:"terms",n:"about"},"mamma.com":{p:"query",n:"mama"},"alltheweb.com":{p:"q",n:"alltheweb"},"voila.fr":{p:"rdata",n:"voila"},"search.virgilio.it":{p:"qs",n:"virgilio"},"baidu.com":{p:"wd",n:"baidu"},"alice.com":{p:"qs",n:"alice"},"yandex.com":{p:"text",
n:"yandex"},"najdi.org.mk":{p:"q",n:"najdi"},"seznam.cz":{p:"q",n:"seznam"},"search.com":{p:"q",n:"search"},"wp.pl":{p:"szukaj ",n:"wirtulana polska"},"online.onetcenter.org":{p:"qt",n:"o*net"},"szukacz.pl":{p:"q",n:"szukacz"},"yam.com":{p:"k",n:"yam"},"pchome.com":{p:"q",n:"pchome"},"kvasir.no":{p:"q",n:"kvasir"},"sesam.no":{p:"q",n:"sesam"},"ozu.es":{p:"q",n:"ozu "},"terra.com":{p:"query",n:"terra"},"mynet.com":{p:"q",n:"mynet"},"ekolay.net":{p:"q",n:"ekolay"},"rambler.ru":{p:"words",n:"rambler"},
google:{p:"q",n:"google"}},d=h.createElement("a"),e={};d.href=a;-1<d.hostname.indexOf("google")&&(n="google");b[n]?(a=b[n],a=new RegExp(a.p+"\x3d.*?([^\x26#]*|$)","gi"),d=d.search.match(a),e.source="SEO",e.medium="organic",e.term=(d?d[0].split("\x3d")[1]:"")||"(not provided)"):n!==q&&(e.source=d.hostname,e.medium="referral");return e}}function w(a,b,d,e,p){a=a+"\x3d"+b+";";d&&(a+="Expires\x3d"+d.toGMTString()+";");e&&(a+="Path\x3d"+e+";");p&&(a+="Domain\x3d"+p+";");h.cookie=a}function t(a){var b=
"; "+h.cookie;a=b.split("; "+a+"\x3d");if(1<a.length)return a.pop().split(";")[0]}function x(a){if(a){var b=h.createElement("a");b.href=a;try{return b.hostname.match(/[^.]*\.[^.]{2,3}(?:\.[^.]{2,3})?$/)[0]}catch(d){}}}var r=h.referrer,f={utmcsr:"direct",utmcmd:"direct",utmccn:"not set"},u=h.location.hostname,q=x(u),n=x(h.referrer),m=t("__utmzzses");u=0;var c=h.location.search.replace("?",""),l=h.location.hash.replace("#","");c=y(c+"#"+l);var g=z(r);l=t("__utmz")||t("__utmzz");r=[];var v={utm_source:"utmcsr",
utm_medium:"utmcmd",utm_campaign:"utmccn",utm_content:"utmcct",utm_term:"utmctr",gclid:"utmgclid",dclid:"utmdclid"},k;m&&n===q&&(g=c=null);if(c&&(c.utm_source||c.gclid||c.dclid)){for(k in c)"undefined"!==typeof c[k]&&(m=v[k],f[m]=c[k]);if(c.gclid&&c.utm_source)parseGoogleParamsSource(c);else if(c.gclid||c.dclid)f.utmcsr="google",f.utmcmd=f.utmgclid?"cpc":"cpm"}else if(g)f.utmcsr=g.source,f.utmcmd=g.medium,g.term&&(f.utmctr=g.term);else if(l)for(f={},l=l.split("|"),v=l.length,g=0;g<v;g++)m=l[g].split("\x3d"),
c=m[0].split(".").pop(),f[c]=m[1];for(k in f)"undefined"!==typeof f[k]&&r.push(k+"\x3d"+f[k]);w("__utmzz",r.join("|"),u,"/",q);w("__utmzzses",1,null,"/",q)})(document);
  </script>
  <script charset="" id="xcntmyAsync" type="text/javascript">
   (function(){var a=document.createElement("script");escape(document.referrer);a.async=!0;a.src=(document.location.protocol==="https:"?"https:":"http:")+"//x.cnt.my/async/track/?r\x3d"+Math.random();var b=document.getElementById("xcntmyAsync");b.parentNode.insertBefore(a,b)})();
  </script>
  <script charset="" id="" type="text/javascript">
   var keyValuePairs=location.search.slice(1).split("\x26"),retorno="",d=new Date,dias=1;d.setTime(d.getTime()+dias*24*60*60*1E3);var expires="expires\x3d"+d.toGMTString();
keyValuePairs.forEach(function(a){a=a.split("\x3d");a[0]=="click_id"&&(document.cookie="clickCityAdsIDShopping\x3d"+a[1]+"; "+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="utm_source"&&(document.cookie="origem\x3d"+a[1]+"; "+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="gclid"&&(document.cookie="origem\x3dadwords;"+expires+";domain\x3d.carrefour.com.br;path\x3d/");a[0]=="utm_content"&&(document.cookie="loja\x3dadwords;"+expires+";domain\x3d.carrefour.com.br;path\x3d/")});
  </script>
  <img aria-hidden="true" src="https://smartbmc.com.br/i/17665/prod/undefined" style="height: 0px !important; width: 0px !important; visibility: hidden !important; display: inherit !important; margin: 0px !important; border: 0px !important; padding: 0px !important;"/>
  <img frameborder="0" height="1" scrolling="no" src="https://public-prod-dspcookiematching.dmxleo.com/dspreply?dspId=2509&amp;dspUserId=zq1knqbeK-BvXIWBxwfK3IQdIAAj2aF3Yn3e3pCLtpw" style="display:none" width="1"/>
  <img height="0" id="xcnt-img-0.9060983194843596" src="//x.cnt.my/px/?r=0.5565793185415311&amp;dom=www.carrefour.com.br&amp;tz=180&amp;sw=625&amp;sh=494&amp;ow=625&amp;oh=494&amp;iw=625&amp;ih=494&amp;scd=24&amp;url=https%3A%2F%2Fwww.carrefour.com.br%2F&amp;ref=https%3A%2F%2Fwww.carrefour.com.br%2Falameda-servicos" style="display: none !important; width: 0px !important; height: 0px !important;" width="0"/>
  <script referrerpolicy="no-referrer-when-downgrade" src="https://api.retargetly.com/data?id=5061&amp;tags=dtm_token_dc%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=dtm_form_uid%3A140208262429587604&amp;tags=dtm_consent_dc%3AUNSPECIFIED&amp;tags=cmps_queried%3Atrue&amp;tags=dtm_token_ls%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=cachebuster%3AGTM-PZL6748-309-1757191080427&amp;tags=tcflag%3Atrue&amp;tags=dtmc_loc%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252F&amp;tags=dtm_token_assignment_type%3A1&amp;tags=dtm_consent_ls%3AUNSPECIFIED&amp;tags=cli_promo_id%3A1&amp;tags=dtm_cid%3A82946&amp;tags=dtm_fid%3A5594&amp;tags=dtmc_ref%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252Falameda-servicos&amp;tags=dtm_clear_tag%3Aall&amp;tags=dtm_zip_code%3A61700-973&amp;tags=dtm_paapi%3A1&amp;tags=data_object_type_code%3A0&amp;tags=dtm_user_dc%3Aric&amp;tags=dtm_id_assgn_type%3A1&amp;tags=dtm_token_sc%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=dtm_state%3ACE&amp;tags=dtmc_coupons%3A%252522%252522&amp;tags=dtm_conv_curr%3ABRL&amp;tags=dtm_user_agent%3AMozilla%252F5.0%2B%2528Linux%253B%2BAndroid%2B6.0%253B%2BNexus%2B5%2BBuild%252FMRA58N%2529%2BAppleWebKit%252F537.36%2B%2528KHTML%252C%2Blike%2BGecko%2529%2BChrome%252F140.0.0.0%2BMobile%2BSafari%252F537.36&amp;tags=dtm_country_code%3ABR&amp;tags=dtmc_client_defined_country%3Abr&amp;tags=init_wl_code%3A3&amp;tags=dtm_consent_ss%3AUNSPECIFIED&amp;tags=ops_test_camp%3Afalse&amp;tags=dtmc_tms%3A4&amp;tags=dtm_dma_code%3A76121&amp;tags=dtm_cmagic%3A06c281&amp;tags=canonical_url%3Ahttps%253A%252F%252Fwww.carrefour.com.br%252F&amp;tags=dtm_token_ss%3AAQAGHcqNlqmAEwEraSSrAQBFAwABAQCYIbg56QEBAJghuDnp&amp;tags=init_ts%3A1757191081169&amp;tags=dtm_client_optout%3Afalse&amp;tags=dtmc_site_language%3Apt&amp;tags=wl_domains_key%3Awww.carrefour.com.br&amp;tags=dtmc_bypass_channel%3A%252522%252522&amp;tags=dtm_promo_id%3A1&amp;tags=dtm_cookies_enabled%3Atrue&amp;tags=dtm_items%3A%252522%252522&amp;tags=dtm_consent%3AUNSPECIFIED&amp;tags=js_ts%3A1757191080678&amp;tags=dtm_form_uid%3A140208262429587604&amp;tags=dtm_token_main%3AAQAHFOXx_5m3zAF3HTgfAQBFAwEBAQCYIbg56QEBAJghwQW9&amp;userid=8d89ee52-46c7-4fa3-a8fe-fe3dcc9db729&amp;sg=&amp;partnerSg=&amp;fp=7689e851-628a-4fad-899b-ebb50fe9e649&amp;platform=Android&amp;fullVersionList=Chromium%2F140.0.7339.80%2C+Not%3DA%3FBrand%2F24.0.0.0%2C+Google+Chrome%2F140.0.7339.80">
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](128);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](132);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](134);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](136);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](138);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](144);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](146);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](148);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](150);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](152);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](154);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](156);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](158);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](160);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](162);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](164);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](166);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](168);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](170);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](172);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](174);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](176);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](178);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](180);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](182);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](184);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](186);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](188);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](190);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](192);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](194);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](196);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](198);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](200);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](202);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](204);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](206);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](208);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](210);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](212);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](214);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
  <script charset="" id="" type="text/javascript">
   (function(){var a=google_tag_manager["rm"]["52123692"](219);a={type:"session.ping",anonymous:a.anonymous,session:a.session,agent:a.agent,url:a.url};fetch("https://sp.vtex.com/event-api/v1/carrefourbr/event",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(a)}).then(function(b){})["catch"](function(b){})})();
  </script>
 </body>
</html>
