<?php
/**
 * EZ Horoscope Automation Messages
 *
 * Contains translated success messages for the page automation feature.
 *
 * @package suspended EZ_Horoscope
 */

// Exit if accessed directly.
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Get the translated automation success message
 *
 * @param string $ezhp_lang The language code.
 * @return array Array with 'message' and 'link_text' keys.
 */
function ezhp_get_automation_success_message($ezhp_lang = 'en')
{
    $ezhp_css_guide_url = 'https://ezhoroscope.com/style-reference-ez-horoscope-blocks/';

    $ezhp_messages = array(
        'en' => array(
            'message'   => "You're off to a great start, but don't stop here! These pages have been created with basic styling and default images to get you up and running quickly. To make them truly yours, click the edit links below to customize each page in the block editor—you can change images, adjust colors, modify text, and configure display options for each block. For even more control, you can add custom CSS to style your horoscope pages to perfectly match your site's design. Check out our %s for examples and documentation.",
            'link_text' => 'CSS styling guide',
        ),
        'ar' => array(
            'message'   => "لقد بدأت بداية رائعة، لكن لا تتوقف هنا! تم إنشاء هذه الصفحات بتنسيق أساسي وصور افتراضية لتبدأ العمل بسرعة. لجعلها خاصة بك حقًا، انقر على روابط التحرير أدناه لتخصيص كل صفحة في محرر الكتل - يمكنك تغيير الصور وضبط الألوان وتعديل النص وتكوين خيارات العرض لكل كتلة. لمزيد من التحكم، يمكنك إضافة CSS مخصص لتنسيق صفحات الأبراج لتتناسب تمامًا مع تصميم موقعك. اطلع على %s للحصول على أمثلة ووثائق.",
            'link_text' => 'دليل تنسيق CSS',
        ),
        'az' => array(
            'message'   => "Əla başladınız, amma burada dayanmayın! Bu səhifələr sizi tez işə salmaq üçün əsas üslub və standart şəkillərlə yaradılıb. Onları həqiqətən özünüzünkü etmək üçün aşağıdakı redaktə keçidlərinə klikləyin və blok redaktorunda hər səhifəni fərdiləşdirin - şəkilləri dəyişə, rəngləri tənzimləyə, mətni redaktə edə və hər blok üçün görüntü seçimlərini konfiqurasiya edə bilərsiniz. Daha çox nəzarət üçün saytınızın dizaynına mükəmməl uyğun gələn bürclər səhifələrinizi stilizə etmək üçün xüsusi CSS əlavə edə bilərsiniz. Nümunələr və sənədlər üçün %s yoxlayın.",
            'link_text' => 'CSS stil bələdçisi',
        ),
        'bg' => array(
            'message'   => "Започнахте страхотно, но не спирайте тук! Тези страници са създадени с основен стил и изображения по подразбиране, за да започнете бързо. За да ги направите наистина ваши, кликнете върху връзките за редактиране по-долу, за да персонализирате всяка страница в блок редактора - можете да променяте изображения, да регулирате цветове, да модифицирате текст и да конфигурирате опциите за показване на всеки блок. За още повече контрол можете да добавите персонализиран CSS, за да стилизирате страниците си с хороскопи така, че да съответстват перфектно на дизайна на вашия сайт. Разгледайте нашето %s за примери и документация.",
            'link_text' => 'ръководство за CSS стилове',
        ),
        'bn' => array(
            'message'   => "আপনি দুর্দান্ত শুরু করেছেন, কিন্তু এখানে থামবেন না! এই পৃষ্ঠাগুলি আপনাকে দ্রুত শুরু করতে সাহায্য করার জন্য মৌলিক স্টাইলিং এবং ডিফল্ট ছবি দিয়ে তৈরি করা হয়েছে। এগুলিকে সত্যিই আপনার করে তুলতে, ব্লক এডিটরে প্রতিটি পৃষ্ঠা কাস্টমাইজ করতে নীচের সম্পাদনা লিঙ্কগুলিতে ক্লিক করুন - আপনি ছবি পরিবর্তন করতে, রং সামঞ্জস্য করতে, টেক্সট পরিবর্তন করতে এবং প্রতিটি ব্লকের জন্য প্রদর্শন বিকল্পগুলি কনফিগার করতে পারেন। আরও বেশি নিয়ন্ত্রণের জন্য, আপনি আপনার সাইটের ডিজাইনের সাথে পুরোপুরি মিলিয়ে আপনার রাশিফল পৃষ্ঠাগুলি স্টাইল করতে কাস্টম CSS যোগ করতে পারেন। উদাহরণ এবং ডকুমেন্টেশনের জন্য আমাদের %s দেখুন।",
            'link_text' => 'CSS স্টাইলিং গাইড',
        ),
        'ca' => array(
            'message'   => "Has començat molt bé, però no t'aturis aquí! Aquestes pàgines s'han creat amb un estil bàsic i imatges predeterminades per posar-te en marxa ràpidament. Per fer-les realment teves, fes clic als enllaços d'edició següents per personalitzar cada pàgina a l'editor de blocs: pots canviar imatges, ajustar colors, modificar text i configurar les opcions de visualització de cada bloc. Per tenir encara més control, pots afegir CSS personalitzat per estilitzar les teves pàgines d'horòscop perquè coincideixin perfectament amb el disseny del teu lloc. Consulta la nostra %s per obtenir exemples i documentació.",
            'link_text' => 'guia d\'estils CSS',
        ),
        'cs' => array(
            'message'   => "Máte skvělý začátek, ale nezastavujte se zde! Tyto stránky byly vytvořeny se základním stylem a výchozími obrázky, abyste mohli rychle začít. Abyste je učinili skutečně svými, klikněte na níže uvedené odkazy pro úpravu a přizpůsobte každou stránku v editoru bloků – můžete měnit obrázky, upravovat barvy, modifikovat text a konfigurovat možnosti zobrazení pro každý blok. Pro ještě větší kontrolu můžete přidat vlastní CSS pro stylování vašich horoskopových stránek tak, aby dokonale odpovídaly designu vašeho webu. Podívejte se na naši %s pro příklady a dokumentaci.",
            'link_text' => 'příručku stylování CSS',
        ),
        'da' => array(
            'message'   => "Du er godt i gang, men stop ikke her! Disse sider er oprettet med grundlæggende styling og standardbilleder for at få dig hurtigt i gang. For at gøre dem virkelig dine, klik på redigeringslinkene nedenfor for at tilpasse hver side i blokeditoren – du kan ændre billeder, justere farver, modificere tekst og konfigurere visningsindstillinger for hver blok. For endnu mere kontrol kan du tilføje brugerdefineret CSS for at style dine horoskopsider, så de passer perfekt til dit websteds design. Tjek vores %s for eksempler og dokumentation.",
            'link_text' => 'CSS-stilguide',
        ),
        'de' => array(
            'message'   => "Sie haben einen großartigen Start hingelegt, aber hören Sie hier nicht auf! Diese Seiten wurden mit grundlegendem Styling und Standardbildern erstellt, um Sie schnell zum Laufen zu bringen. Um sie wirklich zu Ihren eigenen zu machen, klicken Sie auf die Bearbeitungslinks unten, um jede Seite im Block-Editor anzupassen – Sie können Bilder ändern, Farben anpassen, Text modifizieren und Anzeigeoptionen für jeden Block konfigurieren. Für noch mehr Kontrolle können Sie benutzerdefiniertes CSS hinzufügen, um Ihre Horoskop-Seiten perfekt an das Design Ihrer Website anzupassen. Schauen Sie sich unseren %s für Beispiele und Dokumentation an.",
            'link_text' => 'CSS-Styling-Leitfaden',
        ),
        'el' => array(
            'message'   => "Έχετε κάνει μια εξαιρετική αρχή, αλλά μην σταματήσετε εδώ! Αυτές οι σελίδες δημιουργήθηκαν με βασική μορφοποίηση και προεπιλεγμένες εικόνες για να ξεκινήσετε γρήγορα. Για να τις κάνετε πραγματικά δικές σας, κάντε κλικ στους παρακάτω συνδέσμους επεξεργασίας για να προσαρμόσετε κάθε σελίδα στον επεξεργαστή μπλοκ – μπορείτε να αλλάξετε εικόνες, να προσαρμόσετε χρώματα, να τροποποιήσετε κείμενο και να διαμορφώσετε τις επιλογές εμφάνισης για κάθε μπλοκ. Για ακόμη περισσότερο έλεγχο, μπορείτε να προσθέσετε προσαρμοσμένο CSS για να διαμορφώσετε τις σελίδες ωροσκοπίου σας ώστε να ταιριάζουν απόλυτα με τον σχεδιασμό του ιστότοπού σας. Δείτε τον %s μας για παραδείγματα και τεκμηρίωση.",
            'link_text' => 'οδηγό στυλ CSS',
        ),
        'eo' => array(
            'message'   => "Vi komencis bonege, sed ne haltu ĉi tie! Ĉi tiuj paĝoj estis kreitaj kun baza stiligo kaj defaŭltaj bildoj por rapide funkciigi vin. Por fari ilin vere viaj, klaku la redaktajn ligilojn sube por personecigi ĉiun paĝon en la bloka redaktilo – vi povas ŝanĝi bildojn, ĝustigi kolorojn, modifi tekston kaj agordi montrajn opciojn por ĉiu bloko. Por eĉ pli da kontrolo, vi povas aldoni propran CSS por stiligi viajn horoskopajn paĝojn por perfekte kongrui kun la dezajno de via retejo. Rigardu nian %s por ekzemploj kaj dokumentado.",
            'link_text' => 'CSS-stilan gvidilon',
        ),
        'es' => array(
            'message'   => "¡Has empezado muy bien, pero no te detengas aquí! Estas páginas se han creado con un estilo básico e imágenes predeterminadas para ponerte en marcha rápidamente. Para hacerlas realmente tuyas, haz clic en los enlaces de edición a continuación para personalizar cada página en el editor de bloques: puedes cambiar imágenes, ajustar colores, modificar texto y configurar las opciones de visualización de cada bloque. Para un control aún mayor, puedes añadir CSS personalizado para estilizar tus páginas de horóscopo y que coincidan perfectamente con el diseño de tu sitio. Consulta nuestra %s para obtener ejemplos y documentación.",
            'link_text' => 'guía de estilos CSS',
        ),
        'et' => array(
            'message'   => "Olete suurepäraselt alustanud, kuid ärge peatuge siin! Need lehed on loodud põhistiili ja vaikepiltidega, et saaksite kiiresti alustada. Et need tõeliselt enda omaks muuta, klõpsake allpool olevatel redigeerimislinkidel, et kohandada iga lehte plokiredaktoris – saate muuta pilte, kohandada värve, muuta teksti ja konfigureerida iga ploki kuvamisvalikuid. Veelgi suurema kontrolli saamiseks saate lisada kohandatud CSS-i, et kujundada oma horoskoopide lehti nii, et need sobiksid ideaalselt teie saidi kujundusega. Vaadake meie %s näidete ja dokumentatsiooni jaoks.",
            'link_text' => 'CSS-i stiili juhendit',
        ),
        'eu' => array(
            'message'   => "Hasiera bikaina izan duzu, baina ez gelditu hemen! Orri hauek oinarrizko estiloarekin eta irudi lehenetsiekin sortu dira azkar martxan jartzeko. Benetan zureak izan daitezen, egin klik beheko edizio esteketan orri bakoitza bloke editorean pertsonalizatzeko - irudiak alda ditzakezu, koloreak doitu, testua aldatu eta bloke bakoitzaren bistaratze aukerak konfiguratu. Are kontrol gehiagorako, CSS pertsonalizatua gehi dezakezu zure horoskopoaren orriak zure gunearen diseinuarekin bat etortzeko. Begiratu gure %s adibideak eta dokumentazioa lortzeko.",
            'link_text' => 'CSS estilo gida',
        ),
        'fa' => array(
            'message'   => "شروع عالی داشتید، اما اینجا متوقف نشوید! این صفحات با استایل‌دهی پایه و تصاویر پیش‌فرض ایجاد شده‌اند تا سریع شروع به کار کنید. برای اینکه آنها را واقعاً از آن خود کنید، روی لینک‌های ویرایش زیر کلیک کنید تا هر صفحه را در ویرایشگر بلوک سفارشی کنید - می‌توانید تصاویر را تغییر دهید، رنگ‌ها را تنظیم کنید، متن را اصلاح کنید و گزینه‌های نمایش هر بلوک را پیکربندی کنید. برای کنترل بیشتر، می‌توانید CSS سفارشی اضافه کنید تا صفحات طالع‌بینی خود را کاملاً با طراحی سایتتان هماهنگ کنید. %s ما را برای نمونه‌ها و مستندات بررسی کنید.",
            'link_text' => 'راهنمای استایل‌دهی CSS',
        ),
        'fi' => array(
            'message'   => "Olet päässyt hyvään alkuun, mutta älä pysähdy tähän! Nämä sivut on luotu perustyyleillä ja oletuskuvilla, jotta pääset nopeasti alkuun. Tehdäksesi niistä todella omiasi, napsauta alla olevia muokkauslinkkejä muokataksesi jokaista sivua lohkoeditorissa – voit vaihtaa kuvia, säätää värejä, muokata tekstiä ja määrittää kunkin lohkon näyttöasetukset. Vielä enemmän hallintaa varten voit lisätä mukautettua CSS:ää tyylitelläksesi horoskooppisivusi vastaamaan täydellisesti sivustosi ulkoasua. Tutustu %s esimerkkejä ja dokumentaatiota varten.",
            'link_text' => 'CSS-tyylioppaaseemme',
        ),
        'fr' => array(
            'message'   => "Vous avez pris un excellent départ, mais ne vous arrêtez pas là ! Ces pages ont été créées avec un style de base et des images par défaut pour vous permettre de démarrer rapidement. Pour les rendre vraiment vôtres, cliquez sur les liens de modification ci-dessous pour personnaliser chaque page dans l'éditeur de blocs – vous pouvez changer les images, ajuster les couleurs, modifier le texte et configurer les options d'affichage de chaque bloc. Pour encore plus de contrôle, vous pouvez ajouter du CSS personnalisé pour styliser vos pages d'horoscope afin qu'elles correspondent parfaitement au design de votre site. Consultez notre %s pour des exemples et de la documentation.",
            'link_text' => 'guide de style CSS',
        ),
        'ga' => array(
            'message'   => "Tá tús iontach agat, ach ná stop anseo! Cruthaíodh na leathanaigh seo le stíl bhunúsach agus íomhánna réamhshocraithe chun tú a chur ag obair go tapa. Chun iad a dhéanamh i ndáiríre duit féin, cliceáil ar na naisc eagarthóireachta thíos chun gach leathanach a shaincheapadh san eagarthóir bloic – is féidir leat íomhánna a athrú, dathanna a choigeartú, téacs a mhodhnú agus roghanna taispeána a chumrú do gach bloc. Le haghaidh níos mó smachta fós, is féidir leat CSS saincheaptha a chur leis chun do leathanaigh horoscóip a stíliú chun teacht go foirfe le dearadh do láithreáin. Féach ar ár %s le haghaidh samplaí agus doiciméadú.",
            'link_text' => 'treoir stíle CSS',
        ),
        'gl' => array(
            'message'   => "Comezaches moi ben, pero non pares aquí! Estas páxinas foron creadas cun estilo básico e imaxes predeterminadas para poñerte en marcha rapidamente. Para facelas realmente túas, fai clic nas ligazóns de edición a continuación para personalizar cada páxina no editor de bloques: podes cambiar imaxes, axustar cores, modificar texto e configurar as opcións de visualización de cada bloque. Para un control aínda maior, podes engadir CSS personalizado para estilizar as túas páxinas de horóscopo para que coincidan perfectamente co deseño do teu sitio. Consulta a nosa %s para obter exemplos e documentación.",
            'link_text' => 'guía de estilos CSS',
        ),
        'he' => array(
            'message'   => "התחלת מצוין, אבל אל תעצור כאן! דפים אלה נוצרו עם עיצוב בסיסי ותמונות ברירת מחדל כדי להתחיל במהירות. כדי להפוך אותם באמת לשלך, לחץ על קישורי העריכה למטה כדי להתאים אישית כל דף בעורך הבלוקים - אתה יכול לשנות תמונות, להתאים צבעים, לשנות טקסט ולהגדיר אפשרויות תצוגה לכל בלוק. לשליטה רבה עוד יותר, אתה יכול להוסיף CSS מותאם אישית כדי לעצב את דפי ההורוסקופ שלך כך שיתאימו בצורה מושלמת לעיצוב האתר שלך. בדוק את %s שלנו לדוגמאות ותיעוד.",
            'link_text' => 'מדריך עיצוב CSS',
        ),
        'hi' => array(
            'message'   => "आपने बहुत अच्छी शुरुआत की है, लेकिन यहीं न रुकें! ये पेज बुनियादी स्टाइलिंग और डिफ़ॉल्ट इमेज के साथ बनाए गए हैं ताकि आप जल्दी शुरू कर सकें। इन्हें वास्तव में अपना बनाने के लिए, ब्लॉक एडिटर में प्रत्येक पेज को कस्टमाइज़ करने के लिए नीचे दिए गए एडिट लिंक पर क्लिक करें - आप इमेज बदल सकते हैं, रंग समायोजित कर सकते हैं, टेक्स्ट संशोधित कर सकते हैं और प्रत्येक ब्लॉक के लिए डिस्प्ले विकल्प कॉन्फ़िगर कर सकते हैं। और भी अधिक नियंत्रण के लिए, आप अपने राशिफल पेजों को अपनी साइट के डिज़ाइन से पूरी तरह मिलाने के लिए कस्टम CSS जोड़ सकते हैं। उदाहरणों और दस्तावेज़ीकरण के लिए हमारी %s देखें।",
            'link_text' => 'CSS स्टाइलिंग गाइड',
        ),
        'hu' => array(
            'message'   => "Remekül kezdted, de ne állj meg itt! Ezek az oldalak alapvető stílussal és alapértelmezett képekkel készültek, hogy gyorsan elindulhass. Ahhoz, hogy igazán a tiéd legyenek, kattints az alábbi szerkesztési linkekre, hogy testreszabd az egyes oldalakat a blokk szerkesztőben – megváltoztathatod a képeket, módosíthatod a színeket, szerkesztheted a szöveget és beállíthatod az egyes blokkok megjelenítési opcióit. Még több irányításért egyéni CSS-t adhatsz hozzá, hogy a horoszkóp oldalaid tökéletesen illeszkedjenek a webhelyed dizájnjához. Nézd meg a %s példákért és dokumentációért.",
            'link_text' => 'CSS stílus útmutatónkat',
        ),
        'id' => array(
            'message'   => "Anda sudah memulai dengan baik, tapi jangan berhenti di sini! Halaman-halaman ini telah dibuat dengan gaya dasar dan gambar default untuk membantu Anda memulai dengan cepat. Untuk menjadikannya benar-benar milik Anda, klik tautan edit di bawah untuk menyesuaikan setiap halaman di editor blok – Anda dapat mengubah gambar, menyesuaikan warna, memodifikasi teks, dan mengonfigurasi opsi tampilan untuk setiap blok. Untuk kontrol lebih lanjut, Anda dapat menambahkan CSS kustom untuk menata halaman horoskop Anda agar sesuai sempurna dengan desain situs Anda. Lihat %s kami untuk contoh dan dokumentasi.",
            'link_text' => 'panduan gaya CSS',
        ),
        'it' => array(
            'message'   => "Hai iniziato alla grande, ma non fermarti qui! Queste pagine sono state create con uno stile di base e immagini predefinite per farti partire rapidamente. Per renderle veramente tue, clicca sui link di modifica qui sotto per personalizzare ogni pagina nell'editor di blocchi – puoi cambiare le immagini, regolare i colori, modificare il testo e configurare le opzioni di visualizzazione per ogni blocco. Per un controllo ancora maggiore, puoi aggiungere CSS personalizzato per stilizzare le tue pagine dell'oroscopo in modo che corrispondano perfettamente al design del tuo sito. Consulta la nostra %s per esempi e documentazione.",
            'link_text' => 'guida allo stile CSS',
        ),
        'ja' => array(
            'message'   => "素晴らしいスタートを切りました。でも、ここで止まらないでください！これらのページは、すぐに始められるように基本的なスタイリングとデフォルトの画像で作成されています。本当に自分のものにするには、以下の編集リンクをクリックしてブロックエディターで各ページをカスタマイズしてください。画像の変更、色の調整、テキストの修正、各ブロックの表示オプションの設定ができます。さらに細かく制御するには、カスタムCSSを追加して、星占いページをサイトのデザインに完璧に合わせることができます。例とドキュメントについては、%sをご覧ください。",
            'link_text' => 'CSSスタイリングガイド',
        ),
        'ko' => array(
            'message'   => "훌륭한 시작입니다. 하지만 여기서 멈추지 마세요! 이 페이지들은 빠르게 시작할 수 있도록 기본 스타일링과 기본 이미지로 생성되었습니다. 진정으로 나만의 것으로 만들려면 아래 편집 링크를 클릭하여 블록 편집기에서 각 페이지를 사용자 지정하세요. 이미지 변경, 색상 조정, 텍스트 수정, 각 블록의 표시 옵션 구성이 가능합니다. 더 많은 제어를 원하시면 사용자 지정 CSS를 추가하여 운세 페이지를 사이트 디자인에 완벽하게 맞출 수 있습니다. 예제와 문서는 %s을(를) 확인하세요.",
            'link_text' => 'CSS 스타일링 가이드',
        ),
        'lt' => array(
            'message'   => "Puikiai pradėjote, bet nesustokite čia! Šie puslapiai buvo sukurti su pagrindiniu stiliumi ir numatytosiomis nuotraukomis, kad galėtumėte greitai pradėti. Kad jie taptų tikrai jūsų, spustelėkite žemiau esančias redagavimo nuorodas, kad pritaikytumėte kiekvieną puslapį blokų redaktoriuje – galite keisti nuotraukas, koreguoti spalvas, modifikuoti tekstą ir konfigūruoti kiekvieno bloko rodymo parinktis. Dar didesnei kontrolei galite pridėti pasirinktinį CSS, kad stilizuotumėte savo horoskopų puslapius taip, kad jie puikiai atitiktų jūsų svetainės dizainą. Peržiūrėkite mūsų %s pavyzdžiams ir dokumentacijai.",
            'link_text' => 'CSS stiliaus vadovą',
        ),
        'lv' => array(
            'message'   => "Jūs esat lieliski sākuši, bet neapstājieties šeit! Šīs lapas ir izveidotas ar pamata stilu un noklusējuma attēliem, lai jūs varētu ātri sākt darbu. Lai padarītu tās patiesi savas, noklikšķiniet uz zemāk esošajām rediģēšanas saitēm, lai pielāgotu katru lapu bloku redaktorā – jūs varat mainīt attēlus, pielāgot krāsas, modificēt tekstu un konfigurēt katra bloka attēlošanas opcijas. Vēl lielākai kontrolei jūs varat pievienot pielāgotu CSS, lai stilizētu savas horoskopu lapas tā, lai tās pilnībā atbilstu jūsu vietnes dizainam. Apskatiet mūsu %s piemēriem un dokumentācijai.",
            'link_text' => 'CSS stila rokasgrāmatu',
        ),
        'ms' => array(
            'message'   => "Anda telah bermula dengan baik, tetapi jangan berhenti di sini! Halaman-halaman ini telah dicipta dengan gaya asas dan imej lalai untuk membolehkan anda bermula dengan cepat. Untuk menjadikannya benar-benar milik anda, klik pautan edit di bawah untuk menyesuaikan setiap halaman dalam editor blok – anda boleh menukar imej, melaraskan warna, mengubah suai teks dan mengkonfigurasi pilihan paparan untuk setiap blok. Untuk kawalan yang lebih, anda boleh menambah CSS tersuai untuk menggayakan halaman horoskop anda agar sepadan dengan reka bentuk laman web anda. Lihat %s kami untuk contoh dan dokumentasi.",
            'link_text' => 'panduan gaya CSS',
        ),
        'nb' => array(
            'message'   => "Du har fått en god start, men ikke stopp her! Disse sidene er opprettet med grunnleggende styling og standardbilder for å få deg raskt i gang. For å gjøre dem virkelig dine, klikk på redigeringslenkene nedenfor for å tilpasse hver side i blokkredigereren – du kan endre bilder, justere farger, modifisere tekst og konfigurere visningsalternativer for hver blokk. For enda mer kontroll kan du legge til tilpasset CSS for å style horoskopsidene dine slik at de passer perfekt med nettstedets design. Sjekk ut vår %s for eksempler og dokumentasjon.",
            'link_text' => 'CSS-stilguide',
        ),
        'nl' => array(
            'message'   => "Je bent goed begonnen, maar stop hier niet! Deze pagina's zijn gemaakt met basisopmaak en standaardafbeeldingen om je snel op weg te helpen. Om ze echt van jou te maken, klik op de bewerkingslinks hieronder om elke pagina aan te passen in de blok-editor – je kunt afbeeldingen wijzigen, kleuren aanpassen, tekst bewerken en weergaveopties voor elk blok configureren. Voor nog meer controle kun je aangepaste CSS toevoegen om je horoscooppagina's te stylen zodat ze perfect bij het ontwerp van je site passen. Bekijk onze %s voor voorbeelden en documentatie.",
            'link_text' => 'CSS-stijlgids',
        ),
        'pl' => array(
            'message'   => "Świetnie zacząłeś, ale nie zatrzymuj się tutaj! Te strony zostały utworzone z podstawowym stylem i domyślnymi obrazami, abyś mógł szybko rozpocząć. Aby uczynić je naprawdę swoimi, kliknij poniższe linki edycji, aby dostosować każdą stronę w edytorze bloków – możesz zmieniać obrazy, dostosowywać kolory, modyfikować tekst i konfigurować opcje wyświetlania dla każdego bloku. Aby uzyskać jeszcze większą kontrolę, możesz dodać własny CSS, aby stylizować strony horoskopu tak, aby idealnie pasowały do projektu Twojej witryny. Sprawdź nasz %s, aby zobaczyć przykłady i dokumentację.",
            'link_text' => 'przewodnik po stylach CSS',
        ),
        'pt' => array(
            'message'   => "Você começou muito bem, mas não pare por aqui! Estas páginas foram criadas com estilo básico e imagens padrão para você começar rapidamente. Para torná-las realmente suas, clique nos links de edição abaixo para personalizar cada página no editor de blocos – você pode alterar imagens, ajustar cores, modificar texto e configurar opções de exibição para cada bloco. Para ainda mais controle, você pode adicionar CSS personalizado para estilizar suas páginas de horóscopo para combinar perfeitamente com o design do seu site. Confira nosso %s para exemplos e documentação.",
            'link_text' => 'guia de estilos CSS',
        ),
        'ro' => array(
            'message'   => "Ai avut un start excelent, dar nu te opri aici! Aceste pagini au fost create cu stilizare de bază și imagini implicite pentru a te pune rapid pe picioare. Pentru a le face cu adevărat ale tale, dă clic pe linkurile de editare de mai jos pentru a personaliza fiecare pagină în editorul de blocuri – poți schimba imaginile, ajusta culorile, modifica textul și configura opțiunile de afișare pentru fiecare bloc. Pentru și mai mult control, poți adăuga CSS personalizat pentru a stiliza paginile tale de horoscop să se potrivească perfect cu designul site-ului tău. Consultă %s pentru exemple și documentație.",
            'link_text' => 'ghidul nostru de stilizare CSS',
        ),
        'ru' => array(
            'message'   => "Вы отлично начали, но не останавливайтесь на этом! Эти страницы созданы с базовым оформлением и изображениями по умолчанию, чтобы вы могли быстро начать работу. Чтобы сделать их по-настоящему своими, нажмите на ссылки редактирования ниже, чтобы настроить каждую страницу в редакторе блоков – вы можете изменять изображения, настраивать цвета, редактировать текст и конфигурировать параметры отображения для каждого блока. Для ещё большего контроля вы можете добавить пользовательский CSS, чтобы стилизовать страницы гороскопов в соответствии с дизайном вашего сайта. Ознакомьтесь с нашим %s для примеров и документации.",
            'link_text' => 'руководством по стилям CSS',
        ),
        'sk' => array(
            'message'   => "Máte skvelý začiatok, ale nezastavujte sa tu! Tieto stránky boli vytvorené so základným štýlom a predvolenými obrázkami, aby ste mohli rýchlo začať. Aby ste ich urobili skutočne svojimi, kliknite na nižšie uvedené odkazy na úpravu a prispôsobte každú stránku v editore blokov – môžete meniť obrázky, upravovať farby, modifikovať text a konfigurovať možnosti zobrazenia pre každý blok. Pre ešte väčšiu kontrolu môžete pridať vlastné CSS na štylizovanie vašich horoskopových stránok tak, aby dokonale zodpovedali dizajnu vašej stránky. Pozrite si náš %s pre príklady a dokumentáciu.",
            'link_text' => 'sprievodcu štýlmi CSS',
        ),
        'sl' => array(
            'message'   => "Odlično ste začeli, vendar ne ustavljajte se tukaj! Te strani so bile ustvarjene z osnovnim oblikovanjem in privzetimi slikami, da boste hitro začeli. Da jih naredite resnično svoje, kliknite spodnje povezave za urejanje, da prilagodite vsako stran v urejevalniku blokov – lahko spremenite slike, prilagodite barve, spremenite besedilo in konfigurirate možnosti prikaza za vsak blok. Za še večji nadzor lahko dodate CSS po meri, da oblikujete svoje horoskopske strani tako, da se popolnoma ujemajo z oblikovanjem vašega spletnega mesta. Oglejte si naš %s za primere in dokumentacijo.",
            'link_text' => 'vodnik po CSS stilih',
        ),
        'sq' => array(
            'message'   => "Keni filluar shkëlqyeshëm, por mos u ndaloni këtu! Këto faqe janë krijuar me stilim bazë dhe imazhe të paracaktuara për t'ju vënë në punë shpejt. Për t'i bërë vërtet tuajat, klikoni lidhjet e redaktimit më poshtë për të personalizuar çdo faqe në redaktorin e blloqeve – mund të ndryshoni imazhet, të rregulloni ngjyrat, të modifikoni tekstin dhe të konfiguroni opsionet e shfaqjes për çdo bllok. Për kontroll edhe më të madh, mund të shtoni CSS të personalizuar për të stiluar faqet tuaja të horoskopit që të përputhen në mënyrë perfekte me dizajnin e faqes suaj. Shikoni %s tonë për shembuj dhe dokumentacion.",
            'link_text' => 'udhëzuesin e stilit CSS',
        ),
        'sv' => array(
            'message'   => "Du har fått en bra start, men stanna inte här! Dessa sidor har skapats med grundläggande styling och standardbilder för att snabbt komma igång. För att göra dem verkligen dina, klicka på redigeringslänkarna nedan för att anpassa varje sida i blockredigeraren – du kan ändra bilder, justera färger, modifiera text och konfigurera visningsalternativ för varje block. För ännu mer kontroll kan du lägga till anpassad CSS för att styla dina horoskopsidor så att de passar perfekt med din webbplats design. Kolla in vår %s för exempel och dokumentation.",
            'link_text' => 'CSS-stilguide',
        ),
        'th' => array(
            'message'   => "คุณเริ่มต้นได้ดีมาก แต่อย่าหยุดแค่นี้! หน้าเหล่านี้ถูกสร้างขึ้นด้วยการจัดรูปแบบพื้นฐานและรูปภาพเริ่มต้นเพื่อให้คุณเริ่มต้นได้อย่างรวดเร็ว หากต้องการทำให้เป็นของคุณอย่างแท้จริง ให้คลิกลิงก์แก้ไขด้านล่างเพื่อปรับแต่งแต่ละหน้าในตัวแก้ไขบล็อก – คุณสามารถเปลี่ยนรูปภาพ ปรับสี แก้ไขข้อความ และกำหนดค่าตัวเลือกการแสดงผลสำหรับแต่ละบล็อก สำหรับการควบคุมที่มากขึ้น คุณสามารถเพิ่ม CSS ที่กำหนดเองเพื่อจัดรูปแบบหน้าดวงของคุณให้ตรงกับการออกแบบของเว็บไซต์ของคุณอย่างสมบูรณ์แบบ ดู %s ของเราสำหรับตัวอย่างและเอกสาร",
            'link_text' => 'คู่มือการจัดรูปแบบ CSS',
        ),
        'tl' => array(
            'message'   => "Maganda ang simula mo, pero huwag kang tumigil dito! Ang mga pahinang ito ay nilikha na may pangunahing estilo at mga default na larawan para mabilis kang makapagsimula. Para gawin itong tunay na sa iyo, i-click ang mga link ng pag-edit sa ibaba para i-customize ang bawat pahina sa block editor – maaari mong baguhin ang mga larawan, ayusin ang mga kulay, baguhin ang teksto, at i-configure ang mga opsyon sa pagpapakita para sa bawat block. Para sa higit pang kontrol, maaari kang magdagdag ng custom na CSS para i-estilo ang iyong mga pahina ng horoscope upang perpektong tumugma sa disenyo ng iyong site. Tingnan ang aming %s para sa mga halimbawa at dokumentasyon.",
            'link_text' => 'gabay sa estilo ng CSS',
        ),
        'tr' => array(
            'message'   => "Harika bir başlangıç yaptınız, ama burada durmayın! Bu sayfalar, hızlıca başlamanız için temel stil ve varsayılan görsellerle oluşturuldu. Onları gerçekten kendinize ait kılmak için aşağıdaki düzenleme bağlantılarına tıklayarak blok düzenleyicide her sayfayı özelleştirin – görselleri değiştirebilir, renkleri ayarlayabilir, metni düzenleyebilir ve her blok için görüntüleme seçeneklerini yapılandırabilirsiniz. Daha fazla kontrol için, burç sayfalarınızı sitenizin tasarımıyla mükemmel şekilde eşleştirmek üzere özel CSS ekleyebilirsiniz. Örnekler ve dokümantasyon için %s sayfamıza göz atın.",
            'link_text' => 'CSS stil kılavuzu',
        ),
        'uk' => array(
            'message'   => "Ви чудово почали, але не зупиняйтеся на цьому! Ці сторінки створені з базовим оформленням та зображеннями за замовчуванням, щоб ви могли швидко розпочати. Щоб зробити їх справді своїми, натисніть на посилання редагування нижче, щоб налаштувати кожну сторінку в редакторі блоків – ви можете змінювати зображення, налаштовувати кольори, редагувати текст та конфігурувати параметри відображення для кожного блоку. Для ще більшого контролю ви можете додати власний CSS, щоб стилізувати сторінки гороскопів відповідно до дизайну вашого сайту. Перегляньте наш %s для прикладів та документації.",
            'link_text' => 'посібник зі стилів CSS',
        ),
        'ur' => array(
            'message'   => "آپ نے بہترین آغاز کیا ہے، لیکن یہاں نہ رکیں! یہ صفحات بنیادی اسٹائلنگ اور ڈیفالٹ تصاویر کے ساتھ بنائے گئے ہیں تاکہ آپ جلدی شروع کر سکیں۔ انہیں واقعی اپنا بنانے کے لیے، بلاک ایڈیٹر میں ہر صفحے کو اپنی مرضی کے مطابق بنانے کے لیے نیچے دیے گئے ترمیمی لنکس پر کلک کریں – آپ تصاویر تبدیل کر سکتے ہیں، رنگ ایڈجسٹ کر سکتے ہیں، متن میں ترمیم کر سکتے ہیں اور ہر بلاک کے لیے ڈسپلے آپشنز ترتیب دے سکتے ہیں۔ مزید کنٹرول کے لیے، آپ اپنے زائچہ صفحات کو اپنی سائٹ کے ڈیزائن سے بالکل مماثل بنانے کے لیے کسٹم CSS شامل کر سکتے ہیں۔ مثالوں اور دستاویزات کے لیے ہماری %s دیکھیں۔",
            'link_text' => 'CSS اسٹائلنگ گائیڈ',
        ),
        'zh' => array(
            'message'   => "您已经有了一个很好的开始，但不要止步于此！这些页面已使用基本样式和默认图片创建，以便您快速启动。要使它们真正成为您自己的，请点击下面的编辑链接在块编辑器中自定义每个页面——您可以更改图片、调整颜色、修改文本并为每个块配置显示选项。如需更多控制，您可以添加自定义 CSS 来设置星座运势页面的样式，使其与您网站的设计完美匹配。查看我们的%s获取示例和文档。",
            'link_text' => 'CSS 样式指南',
        ),
    );

    // Get the message for the requested language, fallback to English
    if (isset($ezhp_messages[$ezhp_lang])) {
        $ezhp_msg = $ezhp_messages[$ezhp_lang];
    } else {
        $ezhp_msg = $ezhp_messages['en'];
    }

    // Build the link HTML
    $ezhp_link_html = '<a href="' . esc_url($ezhp_css_guide_url) . '" target="_blank" rel="noopener noreferrer">' . esc_html($ezhp_msg['link_text']) . '</a>';

    // Return the formatted message with the link
    return sprintf($ezhp_msg['message'], $ezhp_link_html);
}