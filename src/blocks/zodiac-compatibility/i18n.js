/* ---------------------------------------------------------
   EZ Horoscope – Shared Translation Dictionary
   Used by zodiac compatibility block UI and dropdowns.
--------------------------------------------------------- */

// RTL language codes
export const EZHP_RTL_LANGUAGES = ['ar', 'fa', 'he', 'ur'];

// Helper function to check if a language is RTL
export function isRtlLanguage(lang) {
    return EZHP_RTL_LANGUAGES.includes(lang);
}

export const EZHP_UI = {
    en: {
        yourSign: "Your Sign:",
        theirSign: "Their Sign:",
        button: "Get Compatibility",
        loading: "Loading…",
        selectBoth: "Please select both zodiac signs.",
        noResult: "No compatibility result found."
    },
    es: {
        yourSign: "Tu signo:",
        theirSign: "Su signo:",
        button: "Obtener compatibilidad",
        loading: "Cargando…",
        selectBoth: "Por favor selecciona ambos signos.",
        noResult: "No se encontró una compatibilidad."
    },
    fr: {
        yourSign: "Votre signe :",
        theirSign: "Son signe :",
        button: "Voir la compatibilité",
        loading: "Chargement…",
        selectBoth: "Veuillez sélectionner les deux signes.",
        noResult: "Aucun résultat trouvé."
    },
    it: {
        yourSign: "Il tuo segno:",
        theirSign: "Il suo segno:",
        button: "Calcola compatibilità",
        loading: "Caricamento…",
        selectBoth: "Seleziona entrambi i segni zodiacali.",
        noResult: "Nessun risultato di compatibilità trovato."
    },
    de: {
        yourSign: "Dein Sternzeichen:",
        theirSign: "Sein/ihr Sternzeichen:",
        button: "Kompatibilität prüfen",
        loading: "Wird geladen…",
        selectBoth: "Bitte wähle beide Sternzeichen aus.",
        noResult: "Keine Kompatibilität gefunden."
    },
    ar: {
        yourSign: "برجك:",
        theirSign: "برجه/برجها:",
        button: "احسب التوافق",
        loading: "جارٍ التحميل…",
        selectBoth: "يرجى اختيار البرجين.",
        noResult: "لا توجد نتيجة توافق."
    },
    bn: {
        yourSign: "আপনার রাশি:",
        theirSign: "তার রাশি:",
        button: "সামঞ্জস্য দেখুন",
        loading: "লোড হচ্ছে…",
        selectBoth: "অনুগ্রহ করে উভয় রাশি নির্বাচন করুন।",
        noResult: "কোনো সামঞ্জস্য ফলাফল পাওয়া যায়নি।"
    },
    cs: {
        yourSign: "Vaše znamení:",
        theirSign: "Jeho/její znamení:",
        button: "Zjistit kompatibilitu",
        loading: "Načítání…",
        selectBoth: "Vyberte prosím obě znamení.",
        noResult: "Nenalezen žádný výsledek kompatibility."
    },
    da: {
        yourSign: "Dit stjernetegn:",
        theirSign: "Deres stjernetegn:",
        button: "Se kompatibilitet",
        loading: "Indlæser…",
        selectBoth: "Vælg venligst begge stjernetegn.",
        noResult: "Ingen kompatibilitet fundet."
    },
    el: {
        yourSign: "Το ζώδιό σας:",
        theirSign: "Το ζώδιό του/της:",
        button: "Δείτε την συμβατότητα",
        loading: "Φόρτωση…",
        selectBoth: "Παρακαλώ επιλέξτε και τα δύο ζώδια.",
        noResult: "Δεν βρέθηκε αποτέλεσμα συμβατότητας."
    },
    et: {
        yourSign: "Sinu tähtkuju:",
        theirSign: "Tema tähtkuju:",
        button: "Vaata sobivust",
        loading: "Laadimine…",
        selectBoth: "Palun vali mõlemad tähtkujud.",
        noResult: "Sobivuse tulemust ei leitud."
    },
    eu: {
        yourSign: "Zure zodia: ",
        theirSign: "Bere zodia:",
        button: "Ikusi bateragarritasuna",
        loading: "Kargatzen…",
        selectBoth: "Mesedez, aukeratu bi zeinuak.",
        noResult: "Ez da bateragarritasunik aurkitu."
    },
    fa: {
        yourSign: "نشانه شما:",
        theirSign: "نشانه او:",
        button: "بررسی سازگاری",
        loading: "در حال بارگذاری…",
        selectBoth: "لطفاً هر دو نشانه را انتخاب کنید.",
        noResult: "نتیجه‌ای برای سازگاری یافت نشد."
    },
    fi: {
        yourSign: "Sinun tähtimerkkisi:",
        theirSign: "Hänen tähtimerkkinsä:",
        button: "Katso yhteensopivuus",
        loading: "Ladataan…",
        selectBoth: "Valitse molemmat tähtimerkit.",
        noResult: "Yhteensopivuustulosta ei löytynyt."
    },
    he: {
        yourSign: "המזל שלך:",
        theirSign: "המזל שלו/שלה:",
        button: "בדוק התאמה",
        loading: "טוען…",
        selectBoth: "נא לבחור את שני המזלות.",
        noResult: "לא נמצאה תוצאת התאמה."
    },
    hi: {
        yourSign: "आपकी राशि:",
        theirSign: "उनकी राशि:",
        button: "अनुकूलता देखें",
        loading: "लोड हो रहा है…",
        selectBoth: "कृपया दोनों राशियाँ चुनें।",
        noResult: "कोई अनुकूलता परिणाम नहीं मिला।"
    },
    hu: {
        yourSign: "A te csillagjegyed:",
        theirSign: "Az ő csillagjegye:",
        button: "Kompatibilitás megtekintése",
        loading: "Betöltés…",
        selectBoth: "Kérjük, válassza ki mindkét csillagjegyet.",
        noResult: "Nem található kompatibilitási eredmény."
    },
    id: {
        yourSign: "Zodiak Anda:",
        theirSign: "Zodiaknya:",
        button: "Lihat kecocokan",
        loading: "Memuat…",
        selectBoth: "Silakan pilih kedua tanda zodiak.",
        noResult: "Tidak ada hasil kecocokan."
    },
    ja: {
        yourSign: "あなたの星座:",
        theirSign: "相手の星座:",
        button: "相性を見る",
        loading: "読み込み中…",
        selectBoth: "両方の星座を選択してください。",
        noResult: "相性結果が見つかりませんでした。"
    },
    ko: {
        yourSign: "당신의 별자리:",
        theirSign: "상대의 별자리:",
        button: "궁합 보기",
        loading: "불러오는 중…",
        selectBoth: "두 별자리를 모두 선택하세요.",
        noResult: "궁합 결과를 찾을 수 없습니다."
    },
    lt: {
        yourSign: "Jūsų ženklas:",
        theirSign: "Jo/jos ženklas:",
        button: "Peržiūrėti suderinamumą",
        loading: "Įkeliama…",
        selectBoth: "Pasirinkite abu ženklus.",
        noResult: "Nerasta suderinamumo rezultato."
    },
    lv: {
        yourSign: "Jūsu zīme:",
        theirSign: "Viņa zīme:",
        button: "Skatīt saderību",
        loading: "Ielādē…",
        selectBoth: "Lūdzu, izvēlieties abas zīmes.",
        noResult: "Saderības rezultāti nav atrasti."
    },
    ms: {
        yourSign: "Tanda anda:",
        theirSign: "Tandanya:",
        button: "Lihat keserasian",
        loading: "Memuat…",
        selectBoth: "Sila pilih kedua-dua tanda zodiak.",
        noResult: "Tiada keputusan keserasian dijumpai."
    },
    nb: {
        yourSign: "Ditt stjernetegn:",
        theirSign: "Deres stjernetegn:",
        button: "Se kompatibilitet",
        loading: "Laster…",
        selectBoth: "Velg begge stjernetegnene.",
        noResult: "Ingen kompatibilitetsresultater funnet."
    },
    nl: {
        yourSign: "Jouw sterrenbeeld:",
        theirSign: "Zijn/haar sterrenbeeld:",
        button: "Bekijk compatibiliteit",
        loading: "Bezig met laden…",
        selectBoth: "Selecteer beide sterrenbeelden.",
        noResult: "Geen compatibiliteitsresultaat gevonden."
    },
    pl: {
        yourSign: "Twój znak zodiaku:",
        theirSign: "Jego/jej znak zodiaku:",
        button: "Sprawdź kompatybilność",
        loading: "Ładowanie…",
        selectBoth: "Wybierz oba znaki zodiaku.",
        noResult: "Brak wyników kompatybilności."
    },
    pt: {
        yourSign: "Seu signo:",
        theirSign: "Signo dele/dela:",
        button: "Ver compatibilidade",
        loading: "Carregando…",
        selectBoth: "Selecione ambos os signos.",
        noResult: "Nenhum resultado de compatibilidade encontrado."
    },
    ro: {
        yourSign: "Zodia ta:",
        theirSign: "Zodia lui/ei:",
        button: "Vezi compatibilitatea",
        loading: "Se încarcă…",
        selectBoth: "Te rugăm să selectezi ambele zodii.",
        noResult: "Nu s-a găsit niciun rezultat de compatibilitate."
    },
    ru: {
        yourSign: "Ваш знак зодиака:",
        theirSign: "Его/ее знак зодиака:",
        button: "Показать совместимость",
        loading: "Загрузка…",
        selectBoth: "Пожалуйста, выберите оба знака зодиака.",
        noResult: "Совместимость не найдена."
    },
    sq: {
        yourSign: "Shenja juaj:",
        theirSign: "Shenja e tij/saj:",
        button: "Shiko përputhshmërinë",
        loading: "Duke ngarkuar…",
        selectBoth: "Ju lutemi zgjidhni të dyja shenjat.",
        noResult: "Nuk u gjet asnjë rezultat përputhshmërie."
    },
    sv: {
        yourSign: "Ditt stjärntecken:",
        theirSign: "Hans/hennes stjärntecken:",
        button: "Visa kompatibilitet",
        loading: "Laddar…",
        selectBoth: "Välj båda stjärntecknen.",
        noResult: "Inga kompatibilitetsresultat hittades."
    },
    th: {
        yourSign: "ราศีของคุณ:",
        theirSign: "ราศีของเขา/เธอ:",
        button: "ดูความเข้ากันได้",
        loading: "กำลังโหลด…",
        selectBoth: "โปรดเลือกทั้งสองราศี",
        noResult: "ไม่พบผลลัพธ์ความเข้ากันได้"
    },
    tl: {
        yourSign: "Iyong tanda:",
        theirSign: "Kanyang tanda:",
        button: "Tingnan ang pagkakatugma",
        loading: "Naglo-load…",
        selectBoth: "Paki-pili ang dalawang zodiac sign.",
        noResult: "Walang nakitang resulta ng pagkakatugma."
    },
    tr: {
        yourSign: "Burcun:",
        theirSign: "Onun burcu:",
        button: "Uyumu gör",
        loading: "Yükleniyor…",
        selectBoth: "Lütfen her iki burcu seçin.",
        noResult: "Uygun uyumluluk sonucu bulunamadı."
    },
    uk: {
        yourSign: "Ваш знак:",
        theirSign: "Його/її знак:",
        button: "Переглянути сумісність",
        loading: "Завантаження…",
        selectBoth: "Будь ласка, оберіть обидва знаки.",
        noResult: "Результат сумісності не знайдено."
    },
    ur: {
        yourSign: "آپ کی نشانی:",
        theirSign: "ان کی نشانی:",
        button: "موافقت دیکھیں",
        loading: "لوڈ ہو رہا ہے…",
        selectBoth: "براہ کرم دونوں نشانیاں منتخب کریں۔",
        noResult: "کوئی مطابقت نتیجہ نہیں ملا۔"
    },
    eo: {
        yourSign: "Via signo:",
        theirSign: "Lia/ŝia signo:",
        button: "Vidi kongruon",
        loading: "Ŝargado…",
        selectBoth: "Bonvolu elekti ambaŭ signojn.",
        noResult: "Neniu kongrueca rezulto trovita."
    },
    ga: {
        yourSign: "Do chomhartha:",
        theirSign: "A chomhartha:",
        button: "Féach comhoiriúnacht",
        loading: "Á lódáil…",
        selectBoth: "Roghnaigh an dá chomhartha le do thoil.",
        noResult: "Níor aimsíodh toradh comhoiriúnachta."
    },
    gl: {
        yourSign: "O teu signo:",
        theirSign: "O seu signo:",
        button: "Ver compatibilidade",
        loading: "Cargando…",
        selectBoth: "Escolle ambos signos.",
        noResult: "Non se atopou ningún resultado de compatibilidade."
    },
    az: {
        yourSign: "Sənin bürcün:",
        theirSign: "Onun bürcü:",
        button: "Uyğunluğu göstər",
        loading: "Yüklənir…",
        selectBoth: "Zəhmət olmasa hər iki bürcü seçin.",
        noResult: "Uyğunluq nəticəsi tapılmadı."
    },
    bg: {
        yourSign: "Вашият знак:",
        theirSign: "Неговият/нейният знак:",
        button: "Виж съвместимостта",
        loading: "Зареждане…",
        selectBoth: "Моля, изберете и двата знака.",
        noResult: "Няма намерен резултат за съвместимост."
    },
    ca: {
        yourSign: "El teu signe:",
        theirSign: "El seu signe:",
        button: "Veure compatibilitat",
        loading: "Carregant…",
        selectBoth: "Seleccioneu tots dos signes.",
        noResult: "No s'ha trobat cap resultat de compatibilitat."
    },
    sk: {
        yourSign: "Vaše znamenie:",
        theirSign: "Jeho/jej znamenie:",
        button: "Zobraziť kompatibilitu",
        loading: "Načítava sa…",
        selectBoth: "Vyberte prosím obe znamenia.",
        noResult: "Nenašiel sa žiadny výsledok kompatibility."
    },
    sl: {
        yourSign: "Vaše znamenje:",
        theirSign: "Njegovo/njeno znamenje:",
        button: "Pokaži kompatibilnost",
        loading: "Nalaganje…",
        selectBoth: "Izberite obe znamenji.",
        noResult: "Ni najdenih rezultatov kompatibilnosti."
    },
    zh: {
        yourSign: "你的星座：",
        theirSign: "对方的星座：",
        button: "查看配对",
        loading: "加载中…",
        selectBoth: "请选择两个星座。",
        noResult: "未找到配对结果。"
    }
};


export const EZHP_ZODIAC = {
    en: {
        aries: "♈ Aries",
        taurus: "♉ Taurus",
        gemini: "♊ Gemini",
        cancer: "♋ Cancer",
        leo: "♌ Leo",
        virgo: "♍ Virgo",
        libra: "♎ Libra",
        scorpio: "♏ Scorpio",
        sagittarius: "♐ Sagittarius",
        capricorn: "♑ Capricorn",
        aquarius: "♒ Aquarius",
        pisces: "♓ Pisces"
    },
    es: {
        aries: "♈ Aries",
        taurus: "♉ Tauro",
        gemini: "♊ Géminis",
        cancer: "♋ Cáncer",
        leo: "♌ Leo",
        virgo: "♍ Virgo",
        libra: "♎ Libra",
        scorpio: "♏ Escorpio",
        sagittarius: "♐ Sagitario",
        capricorn: "♑ Capricornio",
        aquarius: "♒ Acuario",
        pisces: "♓ Piscis"
    },
    fr: {
        aries: "♈ Bélier",
        taurus: "♉ Taureau",
        gemini: "♊ Gémeaux",
        cancer: "♋ Cancer",
        leo: "♌ Lion",
        virgo: "♍ Vierge",
        libra: "♎ Balance",
        scorpio: "♏ Scorpion",
        sagittarius: "♐ Sagittaire",
        capricorn: "♑ Capricorne",
        aquarius: "♒ Verseau",
        pisces: "♓ Poissons"
    },
    it: {
        aries: "♈ Ariete",
        taurus: "♉ Toro",
        gemini: "♊ Gemelli",
        cancer: "♋ Cancro",
        leo: "♌ Leone",
        virgo: "♍ Vergine",
        libra: "♎ Bilancia",
        scorpio: "♏ Scorpione",
        sagittarius: "♐ Sagittario",
        capricorn: "♑ Capricorno",
        aquarius: "♒ Acquario",
        pisces: "♓ Pesci"
    },
    de: {
        aries: "♈ Widder",
        taurus: "♉ Stier",
        gemini: "♊ Zwillinge",
        cancer: "♋ Krebs",
        leo: "♌ Löwe",
        virgo: "♍ Jungfrau",
        libra: "♎ Waage",
        scorpio: "♏ Skorpion",
        sagittarius: "♐ Schütze",
        capricorn: "♑ Steinbock",
        aquarius: "♒ Wassermann",
        pisces: "♓ Fische"
    },
    ar: {
        aries: "♈ الحمل",
        taurus: "♉ الثور",
        gemini: "♊ الجوزاء",
        cancer: "♋ السرطان",
        leo: "♌ الأسد",
        virgo: "♍ العذراء",
        libra: "♎ الميزان",
        scorpio: "♏ العقرب",
        sagittarius: "♐ القوس",
        capricorn: "♑ الجدي",
        aquarius: "♒ الدلو",
        pisces: "♓ الحوت"
    },
    bn: {
        aries: "♈ মেষ",
        taurus: "♉ বৃষ",
        gemini: "♊ মিথুন",
        cancer: "♋ কর্কট",
        leo: "♌ সিংহ",
        virgo: "♍ কন্যা",
        libra: "♎ তুলা",
        scorpio: "♏ বৃশ্চিক",
        sagittarius: "♐ ধনু",
        capricorn: "♑ মকর",
        aquarius: "♒ কুম্ভ",
        pisces: "♓ মীন"
    },
    cs: {
        aries: "♈ Beran",
        taurus: "♉ Býk",
        gemini: "♊ Blíženci",
        cancer: "♋ Rak",
        leo: "♌ Lev",
        virgo: "♍ Panna",
        libra: "♎ Váhy",
        scorpio: "♏ Štír",
        sagittarius: "♐ Střelec",
        capricorn: "♑ Kozoroh",
        aquarius: "♒ Vodnář",
        pisces: "♓ Ryby"
    },
    da: {
        aries: "♈ Vædderen",
        taurus: "♉ Tyren",
        gemini: "♊ Tvillingerne",
        cancer: "♋ Krebsen",
        leo: "♌ Løven",
        virgo: "♍ Jomfruen",
        libra: "♎ Vægten",
        scorpio: "♏ Skorpionen",
        sagittarius: "♐ Skytten",
        capricorn: "♑ Stenbukken",
        aquarius: "♒ Vandmanden",
        pisces: "♓ Fiskene"
    },
    el: {
        aries: "♈ Κριός",
        taurus: "♉ Ταύρος",
        gemini: "♊ Δίδυμοι",
        cancer: "♋ Καρκίνος",
        leo: "♌ Λέων",
        virgo: "♍ Παρθένος",
        libra: "♎ Ζυγός",
        scorpio: "♏ Σκορπιός",
        sagittarius: "♐ Τοξότης",
        capricorn: "♑ Αιγόκερως",
        aquarius: "♒ Υδροχόος",
        pisces: "♓ Ιχθύες"
    },
    et: {
        aries: "♈ Jäär",
        taurus: "♉ Sõnn",
        gemini: "♊ Kaksikud",
        cancer: "♋ Vähk",
        leo: "♌ Lõvi",
        virgo: "♍ Neitsi",
        libra: "♎ Kaalud",
        scorpio: "♏ Skorpion",
        sagittarius: "♐ Ambur",
        capricorn: "♑ Kaljukits",
        aquarius: "♒ Veevalaja",
        pisces: "♓ Kalad"
    },
    eu: {
        aries: "♈ Aries",
        taurus: "♉ Tauro",
        gemini: "♊ Gemini",
        cancer: "♋ Cancer",
        leo: "♌ Leo",
        virgo: "♍ Birjina",
        libra: "♎ Libra",
        scorpio: "♏ Eskorpio",
        sagittarius: "♐ Sagitario",
        capricorn: "♑ Kaprikornio",
        aquarius: "♒ Akuario",
        pisces: "♓ Arrainak"
    },
    fa: {
        aries: "♈ حمل",
        taurus: "♉ ثور",
        gemini: "♊ جوزا",
        cancer: "♋ سرطان",
        leo: "♌ اسد",
        virgo: "♍ سنبله",
        libra: "♎ میزان",
        scorpio: "♏ عقرب",
        sagittarius: "♐ قوس",
        capricorn: "♑ جدی",
        aquarius: "♒ دلو",
        pisces: "♓ حوت"
    },
    fi: {
        aries: "♈ Oinas",
        taurus: "♉ Härkä",
        gemini: "♊ Kaksoset",
        cancer: "♋ Rapu",
        leo: "♌ Leijona",
        virgo: "♍ Neitsyt",
        libra: "♎ Vaaka",
        scorpio: "♏ Skorpioni",
        sagittarius: "♐ Jousimies",
        capricorn: "♑ Kauris",
        aquarius: "♒ Vesimies",
        pisces: "♓ Kalat"
    },
    he: {
        aries: "♈ טלה",
        taurus: "♉ שור",
        gemini: "♊ תאומים",
        cancer: "♋ סרטן",
        leo: "♌ אריה",
        virgo: "♍ בתולה",
        libra: "♎ מאזניים",
        scorpio: "♏ עקרב",
        sagittarius: "♐ קשת",
        capricorn: "♑ גדי",
        aquarius: "♒ דלי",
        pisces: "♓ דגים"
    },
    hi: {
        aries: "♈ मेष",
        taurus: "♉ वृषभ",
        gemini: "♊ मिथुन",
        cancer: "♋ कर्क",
        leo: "♌ सिंह",
        virgo: "♍ कन्या",
        libra: "♎ तुला",
        scorpio: "♏ वृश्चिक",
        sagittarius: "♐ धनु",
        capricorn: "♑ मकर",
        aquarius: "♒ कुंभ",
        pisces: "♓ मीन"
    },
    hu: {
        aries: "♈ Kos",
        taurus: "♉ Bika",
        gemini: "♊ Ikrek",
        cancer: "♋ Rák",
        leo: "♌ Oroszlán",
        virgo: "♍ Szűz",
        libra: "♎ Mérleg",
        scorpio: "♏ Skorpió",
        sagittarius: "♐ Nyilas",
        capricorn: "♑ Bak",
        aquarius: "♒ Vízöntő",
        pisces: "♓ Halak"
    },
    id: {
        aries: "♈ Aries",
        taurus: "♉ Taurus",
        gemini: "♊ Gemini",
        cancer: "♋ Cancer",
        leo: "♌ Leo",
        virgo: "♍ Virgo",
        libra: "♎ Libra",
        scorpio: "♏ Scorpio",
        sagittarius: "♐ Sagitarius",
        capricorn: "♑ Capricorn",
        aquarius: "♒ Aquarius",
        pisces: "♓ Pisces"
    },
    ja: {
        aries: "♈ おひつじ座",
        taurus: "♉ おうし座",
        gemini: "♊ ふたご座",
        cancer: "♋ かに座",
        leo: "♌ しし座",
        virgo: "♍ おとめ座",
        libra: "♎ てんびん座",
        scorpio: "♏ さそり座",
        sagittarius: "♐ いて座",
        capricorn: "♑ やぎ座",
        aquarius: "♒ みずがめ座",
        pisces: "♓ うお座"
    },
    ko: {
        aries: "♈ 양자리",
        taurus: "♉ 황소자리",
        gemini: "♊ 쌍둥이자리",
        cancer: "♋ 게자리",
        leo: "♌ 사자자리",
        virgo: "♍ 처녀자리",
        libra: "♎ 천칭자리",
        scorpio: "♏ 전갈자리",
        sagittarius: "♐ 사수자리",
        capricorn: "♑ 염소자리",
        aquarius: "♒ 물병자리",
        pisces: "♓ 물고기자리"
    },
    lt: {
        aries: "♈ Avinas",
        taurus: "♉ Jautis",
        gemini: "♊ Dvyniai",
        cancer: "♋ Vėžys",
        leo: "♌ Liūtas",
        virgo: "♍ Mergelė",
        libra: "♎ Svarstyklės",
        scorpio: "♏ Skorpionas",
        sagittarius: "♐ Šaulys",
        capricorn: "♑ Ožiaragis",
        aquarius: "♒ Vandenis",
        pisces: "♓ Žuvys"
    },
    lv: {
        aries: "♈ Auns",
        taurus: "♉ Vērsis",
        gemini: "♊ Dvīņi",
        cancer: "♋ Vēzis",
        leo: "♌ Lauva",
        virgo: "♍ Jaunava",
        libra: "♎ Svari",
        scorpio: "♏ Skorpions",
        sagittarius: "♐ Strēlnieks",
        capricorn: "♑ Mežāzis",
        aquarius: "♒ Ūdensvīrs",
        pisces: "♓ Zivis"
    },
    ms: {
        aries: "♈ Aries",
        taurus: "♉ Taurus",
        gemini: "♊ Gemini",
        cancer: "♋ Kanser",
        leo: "♌ Leo",
        virgo: "♍ Virgo",
        libra: "♎ Libra",
        scorpio: "♏ Skorpio",
        sagittarius: "♐ Sagitarius",
        capricorn: "♑ Capricorn",
        aquarius: "♒ Aquarius",
        pisces: "♓ Pisces"
    },
    nb: {
        aries: "♈ Væren",
        taurus: "♉ Tyren",
        gemini: "♊ Tvillingene",
        cancer: "♋ Krepsen",
        leo: "♌ Løven",
        virgo: "♍ Jomfruen",
        libra: "♎ Vekten",
        scorpio: "♏ Skorpionen",
        sagittarius: "♐ Skytten",
        capricorn: "♑ Steinbukken",
        aquarius: "♒ Vannmannen",
        pisces: "♓ Fiskene"
    },
    nl: {
        aries: "♈ Ram",
        taurus: "♉ Stier",
        gemini: "♊ Tweelingen",
        cancer: "♋ Kreeft",
        leo: "♌ Leeuw",
        virgo: "♍ Maagd",
        libra: "♎ Weegschaal",
        scorpio: "♏ Schorpioen",
        sagittarius: "♐ Boogschutter",
        capricorn: "♑ Steenbok",
        aquarius: "♒ Waterman",
        pisces: "♓ Vissen"
    },
    pl: {
        aries: "♈ Baran",
        taurus: "♉ Byk",
        gemini: "♊ Bliźnięta",
        cancer: "♋ Rak",
        leo: "♌ Lew",
        virgo: "♍ Panna",
        libra: "♎ Waga",
        scorpio: "♏ Skorpion",
        sagittarius: "♐ Strzelec",
        capricorn: "♑ Koziorożec",
        aquarius: "♒ Wodnik",
        pisces: "♓ Ryby"
    },
    pt: {
        aries: "♈ Áries",
        taurus: "♉ Touro",
        gemini: "♊ Gêmeos",
        cancer: "♋ Câncer",
        leo: "♌ Leão",
        virgo: "♍ Virgem",
        libra: "♎ Libra",
        scorpio: "♏ Escorpião",
        sagittarius: "♐ Sagitário",
        capricorn: "♑ Capricórnio",
        aquarius: "♒ Aquário",
        pisces: "♓ Peixes"
    },
    ro: {
        aries: "♈ Berbec",
        taurus: "♉ Taur",
        gemini: "♊ Gemeni",
        cancer: "♋ Rac",
        leo: "♌ Leu",
        virgo: "♍ Fecioară",
        libra: "♎ Balanță",
        scorpio: "♏ Scorpion",
        sagittarius: "♐ Săgetător",
        capricorn: "♑ Capricorn",
        aquarius: "♒ Vărsător",
        pisces: "♓ Pești"
    },
    ru: {
        aries: "♈ Овен",
        taurus: "♉ Телец",
        gemini: "♊ Близнецы",
        cancer: "♋ Рак",
        leo: "♌ Лев",
        virgo: "♍ Дева",
        libra: "♎ Весы",
        scorpio: "♏ Скорпион",
        sagittarius: "♐ Стрелец",
        capricorn: "♑ Козерог",
        aquarius: "♒ Водолей",
        pisces: "♓ Рыбы"
    },
    sq: {
        aries: "♈ Dashi",
        taurus: "♉ Demi",
        gemini: "♊ Binjakët",
        cancer: "♋ Gaforrja",
        leo: "♌ Luani",
        virgo: "♍ Virgjëresha",
        libra: "♎ Peshorja",
        scorpio: "♏ Akrepi",
        sagittarius: "♐ Shigjetari",
        capricorn: "♑ Bricjapi",
        aquarius: "♒ Ujori",
        pisces: "♓ Peshqit"
    },
    sv: {
        aries: "♈ Väduren",
        taurus: "♉ Oxen",
        gemini: "♊ Tvillingarna",
        cancer: "♋ Kräftan",
        leo: "♌ Lejonet",
        virgo: "♍ Jungfrun",
        libra: "♎ Vågen",
        scorpio: "♏ Skorpionen",
        sagittarius: "♐ Skytten",
        capricorn: "♑ Stenbocken",
        aquarius: "♒ Vattumannen",
        pisces: "♓ Fiskarna"
    },
    th: {
        aries: "♈ ราศีเมษ",
        taurus: "♉ ราศีพฤษภ",
        gemini: "♊ ราศีเมถุน",
        cancer: "♋ ราศีกรกฎ",
        leo: "♌ ราศีสิงห์",
        virgo: "♍ ราศีกันย์",
        libra: "♎ ราศีตุล",
        scorpio: "♏ ราศีพิจิก",
        sagittarius: "♐ ราศีธนู",
        capricorn: "♑ ราศีมังกร",
        aquarius: "♒ ราศีกุมภ์",
        pisces: "♓ ราศีมีน"
    },
    tl: {
        aries: "♈ Aries",
        taurus: "♉ Taurus",
        gemini: "♊ Gemini",
        cancer: "♋ Cancer",
        leo: "♌ Leo",
        virgo: "♍ Virgo",
        libra: "♎ Libra",
        scorpio: "♏ Scorpio",
        sagittarius: "♐ Sagittarius",
        capricorn: "♑ Capricorn",
        aquarius: "♒ Aquarius",
        pisces: "♓ Pisces"
    },
    tr: {
        aries: "♈ Koç",
        taurus: "♉ Boğa",
        gemini: "♊ İkizler",
        cancer: "♋ Yengeç",
        leo: "♌ Aslan",
        virgo: "♍ Başak",
        libra: "♎ Terazi",
        scorpio: "♏ Akrep",
        sagittarius: "♐ Yay",
        capricorn: "♑ Oğlak",
        aquarius: "♒ Kova",
        pisces: "♓ Balık"
    },
    uk: {
        aries: "♈ Овен",
        taurus: "♉ Телець",
        gemini: "♊ Близнюки",
        cancer: "♋ Рак",
        leo: "♌ Лев",
        virgo: "♍ Діва",
        libra: "♎ Терези",
        scorpio: "♏ Скорпіон",
        sagittarius: "♐ Стрілець",
        capricorn: "♑ Козоріг",
        aquarius: "♒ Водолій",
        pisces: "♓ Риби"
    },
    ur: {
        aries: "♈ حمل",
        taurus: "♉ ثور",
        gemini: "♊ جوزا",
        cancer: "♋ سرطان",
        leo: "♌ اسد",
        virgo: "♍ سنبلہ",
        libra: "♎ میزان",
        scorpio: "♏ عقرب",
        sagittarius: "♐ قوس",
        capricorn: "♑ جدی",
        aquarius: "♒ دلو",
        pisces: "♓ حوت"
    },
    eo: {
        aries: "♈ Arieso",
        taurus: "♉ Taŭro",
        gemini: "♊ Ĝemeloj",
        cancer: "♋ Kankro",
        leo: "♌ Leono",
        virgo: "♍ Virgulino",
        libra: "♎ Pesilo",
        scorpio: "♏ Skorpio",
        sagittarius: "♐ Sagitario",
        capricorn: "♑ Kaprikorno",
        aquarius: "♒ Akvaro",
        pisces: "♓ Fiŝoj"
    },
    ga: {
        aries: "♈ Reithe",
        taurus: "♉ Tarbh",
        gemini: "♊ Cúpla",
        cancer: "♋ Ailse",
        leo: "♌ Leon",
        virgo: "♍ Mhaighdean",
        libra: "♎ Libra",
        scorpio: "♏ Scairp",
        sagittarius: "♐ Saighdeoir",
        capricorn: "♑ Gabhar",
        aquarius: "♒ Uisceadóir",
        pisces: "♓ Héisc"
    },
    gl: {
        aries: "♈ Aries",
        taurus: "♉ Tauro",
        gemini: "♊ Xemelgos",
        cancer: "♋ Cáncer",
        leo: "♌ Leo",
        virgo: "♍ Virxe",
        libra: "♎ Libra",
        scorpio: "♏ Escorpión",
        sagittarius: "♐ Saxitario",
        capricorn: "♑ Capricornio",
        aquarius: "♒ Acuario",
        pisces: "♓ Peixes"
    },
    az: {
        aries: "♈ Qoç",
        taurus: "♉ Buğa",
        gemini: "♊ Əkizlər",
        cancer: "♋ Xərçəng",
        leo: "♌ Şir",
        virgo: "♍ Qız",
        libra: "♎ Tərəzi",
        scorpio: "♏ Əqrəb",
        sagittarius: "♐ Oxatan",
        capricorn: "♑ Oğlaq",
        aquarius: "♒ Dolça",
        pisces: "♓ Balıqlar"
    },
    bg: {
        aries: "♈ Овен",
        taurus: "♉ Телец",
        gemini: "♊ Близнаци",
        cancer: "♋ Рак",
        leo: "♌ Лъв",
        virgo: "♍ Дева",
        libra: "♎ Везни",
        scorpio: "♏ Скорпион",
        sagittarius: "♐ Стрелец",
        capricorn: "♑ Козирог",
        aquarius: "♒ Водолей",
        pisces: "♓ Риби"
    },
    ca: {
        aries: "♈ Àries",
        taurus: "♉ Taure",
        gemini: "♊ Bessons",
        cancer: "♋ Cranc",
        leo: "♌ Lleó",
        virgo: "♍ Verge",
        libra: "♎ Balança",
        scorpio: "♏ Escorpí",
        sagittarius: "♐ Sagitari",
        capricorn: "♑ Capricorn",
        aquarius: "♒ Aquari",
        pisces: "♓ Peixos"
    },
    sk: {
        aries: "♈ Baran",
        taurus: "♉ Býk",
        gemini: "♊ Blíženci",
        cancer: "♋ Rak",
        leo: "♌ Lev",
        virgo: "♍ Panna",
        libra: "♎ Váhy",
        scorpio: "♏ Škorpión",
        sagittarius: "♐ Strelec",
        capricorn: "♑ Kozorožec",
        aquarius: "♒ Vodnár",
        pisces: "♓ Ryby"
    },
    sl: {
        aries: "♈ Oven",
        taurus: "♉ Bik",
        gemini: "♊ Dvojčka",
        cancer: "♋ Rak",
        leo: "♌ Lev",
        virgo: "♍ Devica",
        libra: "♎ Tehtnica",
        scorpio: "♏ Škorpijon",
        sagittarius: "♐ Strelec",
        capricorn: "♑ Kozorog",
        aquarius: "♒ Vodnar",
        pisces: "♓ Ribi"
    },
    zh: {
        aries: "♈ 白羊座",
        taurus: "♉ 金牛座",
        gemini: "♊ 双子座",
        cancer: "♋ 巨蟹座",
        leo: "♌ 狮子座",
        virgo: "♍ 处女座",
        libra: "♎ 天秤座",
        scorpio: "♏ 天蝎座",
        sagittarius: "♐ 射手座",
        capricorn: "♑ 摩羯座",
        aquarius: "♒ 水瓶座",
        pisces: "♓ 双鱼座"
    }
};