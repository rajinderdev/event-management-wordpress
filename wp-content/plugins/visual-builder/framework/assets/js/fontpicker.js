/**
 * jQuery.fontpicker - A font picker for Google Web Fonts and local fonts.
 *
 * Made by Arjan Haverkamp, https://www.webgear.nl
 * Copyright 2020-2023 Arjan Haverkamp
 * MIT Licensed
 * @version 1.6 - 2023-03-21
 * @url https://github.com/av01d/fontpicker-jquery-plugin
 */

(function($){

	var pluginName = 'fontpicker';
	var fontsLoaded = {};

	var googleFontLangs = {
  		'ltr': 'Left to Right',
		'rtl': 'Right to Left',
 		 
	};

	var googleFontCats = ['serif', 'sans-serif', 'display', 'handwriting', 'monospace'];

	// Object.keys(..).length for all browsers, including IE <= 11:
	function objLength(obj) {
		var nr = 0;
		for (var i in obj) {
			if (obj.hasOwnProperty(i)) { nr++; }
		}
		return nr;
	}

	$.fn.vb_fontpicker = function(options) {

		var __scrollIntoViewIfNeeded = function(elem) {
			var container = elem.parentElement;
			var rectElem = elem.getBoundingClientRect(), rectContainer = container.getBoundingClientRect();
			if (rectElem.bottom > rectContainer.bottom) { elem.scrollIntoView(false); }
			if (rectElem.top < rectContainer.top) { elem.scrollIntoView(); }
		};

		/**
		 * Utility function for getting/setting cookies.
		 * This function stores multiple values in one single cookie: max efficiency!
		 * Also: this function gets/sets cookies that PHP can also get/set (static Cookie class).
		 * Cookies are valid for 365 days.
		 *
		 * @param {string} key Name of the value to store.
		 * @param {string} value Value to store. Omit to get a cookie, provide to set a cookie.
		 * @return {string} The value for a cookie (when value is omitted, of course).
		 */
		var __cookie = function(key, value) {
			var cookieName = 'jqfs', cookieDays = 365, result, date = new Date(), jar = {}, expires = '', x, pts, pt;
			result = (result = new RegExp('(?:^|; )'+cookieName+'=([^;]*)').exec(document.cookie)) ? decodeURIComponent(result[1]) : null;

			if (null !== result) {
				pts = result.split('||');
				for (x in pts) {
					try {
						pt = pts[x].split('|',2);
						jar[pt[0]] = pt[1];
					} catch (e) {}
				}
			}

			// Get cookie:
			if (1 === arguments.length) {
				return jar[key];
			}

			// Set cookie
			if (null === value || false === value) {
				delete jar[key];
			}
			else {
				jar[key] = value;
			}

			pts = [];
			for (x in jar) {
				pts.push(x+'|'+jar[x]);
			}

			if (cookieDays > 0) {
				date.setTime(date.getTime()+(cookieDays*24*60*60*1000));
				expires = '; expires='+date.toGMTString();
			}
			document.cookie = cookieName + '=' + encodeURIComponent(pts.join('||')) + '; path=/; SameSite=Lax' + expires;
		};

		var __googleFonts = {
			// This list was last updated on March 21, 2023
			"ABeeZee": {
				"category": "sans-serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Abel": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Abhaya Libre": {
				"category": "serif",
				"variants": "400,500,600,700,800",
				"subsets": "ltr,ltr-ext,sinhala"
			},
			"Aboreto": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Abril Fatface": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Abyssinica SIL": {
				"category": "serif",
				"variants": "400",
				"subsets": "ethiopic,ltr,ltr-ext"
			},
			"Aclonica": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Acme": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Actor": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Adamina": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Advent Pro": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext"
			},
			"Aguafina Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Akaya Kanadaka": {
				"category": "display",
				"variants": "400",
				"subsets": "kannada,ltr,ltr-ext"
			},
			"Akaya Telivigala": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,telugu"
			},
			"Akronim": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Akshar": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Aladin": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Alata": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Alatsi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Albert Sans": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Aldrich": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Alef": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "hebrew,ltr"
			},
			"Alegreya": {
				"category": "serif",
				"variants": "400,500,600,700,800,900,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Alegreya SC": {
				"category": "serif",
				"variants": "400,400i,500,500i,700,700i,800,800i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Alegreya Sans": {
				"category": "sans-serif",
				"variants": "100,100i,300,300i,400,400i,500,500i,700,700i,800,800i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Alegreya Sans SC": {
				"category": "sans-serif",
				"variants": "100,100i,300,300i,400,400i,500,500i,700,700i,800,800i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Aleo": {
				"category": "serif",
				"variants": "300,300i,400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Alex Brush": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Alexandria": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "rtl,ltr,ltr-ext,vietnamese"
			},
			"Alfa Slab One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Alice": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Alike": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Alike Angular": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Alkalami": {
				"category": "serif",
				"variants": "400",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Allan": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Allerta": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Allerta Stencil": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Allison": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Allura": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Almarai": {
				"category": "sans-serif",
				"variants": "300,400,700,800",
				"subsets": "rtl"
			},
			"Almendra": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Almendra Display": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Almendra SC": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Alumni Sans": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Alumni Sans Collegiate One": {
				"category": "sans-serif",
				"variants": "400,400i",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Alumni Sans Inline One": {
				"category": "display",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Alumni Sans Pinstripe": {
				"category": "sans-serif",
				"variants": "400,400i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Amarante": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Amaranth": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr"
			},
			"Amatic SC": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "cyrillic,hebrew,ltr,ltr-ext,vietnamese"
			},
			"Amethysta": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Amiko": {
				"category": "sans-serif",
				"variants": "400,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Amiri": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Amiri Quran": {
				"category": "serif",
				"variants": "400",
				"subsets": "rtl,ltr"
			},
			"Amita": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Anaheim": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Andada Pro": {
				"category": "serif",
				"variants": "400,500,600,700,800,400i,500i,600i,700i,800i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Andika": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Anek Bangla": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "bengali,ltr,ltr-ext"
			},
			"Anek Devanagari": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Anek Gujarati": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "gujarati,ltr,ltr-ext"
			},
			"Anek Gurmukhi": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "gurmukhi,ltr,ltr-ext"
			},
			"Anek Kannada": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "kannada,ltr,ltr-ext"
			},
			"Anek ltr": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Anek Malayalam": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,malayalam"
			},
			"Anek Odia": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,oriya"
			},
			"Anek Tamil": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,tamil"
			},
			"Anek Telugu": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,telugu"
			},
			"Angkor": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Annie Use Your Telescope": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Anonymous Pro": {
				"category": "monospace",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,greek,ltr,ltr-ext"
			},
			"Antic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Antic Didone": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Antic Slab": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Anton": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Antonio": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "ltr,ltr-ext"
			},
			"Anybody": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Arapey": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"Arbutus": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Arbutus Slab": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Architects Daughter": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Archivo": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Archivo Black": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Archivo Narrow": {
				"category": "sans-serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Are You Serious": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Aref Ruqaa": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Aref Ruqaa Ink": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Arima": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "greek,greek-ext,ltr,ltr-ext,malayalam,tamil,vietnamese"
			},
			"Arima Madurai": {
				"category": "display",
				"variants": "100,200,300,400,500,700,800,900",
				"subsets": "ltr,ltr-ext,tamil,vietnamese"
			},
			"Arimo": {
				"category": "sans-serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,hebrew,ltr,ltr-ext,vietnamese"
			},
			"Arizonia": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Armata": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Arsenal": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Artifika": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Arvo": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr"
			},
			"Arya": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Asap": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Asap Condensed": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Asar": {
				"category": "serif",
				"variants": "400",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Asset": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Assistant": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Astloch": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Asul": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Athiti": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Atkinson Hyperlegible": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Atma": {
				"category": "display",
				"variants": "300,400,500,600,700",
				"subsets": "bengali,ltr,ltr-ext"
			},
			"Atomic Age": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Aubrey": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Audiowide": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Autour One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Average": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Average Sans": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Averia Gruesa Libre": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Averia Libre": {
				"category": "display",
				"variants": "300,300i,400,400i,700,700i",
				"subsets": "ltr"
			},
			"Averia Sans Libre": {
				"category": "display",
				"variants": "300,300i,400,400i,700,700i",
				"subsets": "ltr"
			},
			"Averia Serif Libre": {
				"category": "display",
				"variants": "300,300i,400,400i,700,700i",
				"subsets": "ltr"
			},
			"Azeret Mono": {
				"category": "monospace",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext"
			},
			"B612": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr"
			},
			"B612 Mono": {
				"category": "monospace",
				"variants": "400,400i,700,700i",
				"subsets": "ltr"
			},
			"BIZ UDGothic": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "cyrillic,greek-ext,japanese,ltr,ltr-ext"
			},
			"BIZ UDMincho": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "cyrillic,greek-ext,japanese,ltr,ltr-ext"
			},
			"BIZ UDPGothic": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "cyrillic,greek-ext,japanese,ltr,ltr-ext"
			},
			"BIZ UDPMincho": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "cyrillic,greek-ext,japanese,ltr,ltr-ext"
			},
			"Babylonica": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Bad Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "cyrillic,ltr"
			},
			"Bahiana": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Bahianita": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Bai Jamjuree": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Bakbak One": {
				"category": "display",
				"variants": "400",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Ballet": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Baloo 2": {
				"category": "display",
				"variants": "400,500,600,700,800",
				"subsets": "devanagari,ltr,ltr-ext,vietnamese"
			},
			"Baloo Bhai 2": {
				"category": "display",
				"variants": "400,500,600,700,800",
				"subsets": "gujarati,ltr,ltr-ext,vietnamese"
			},
			"Baloo Bhaijaan 2": {
				"category": "display",
				"variants": "400,500,600,700,800",
				"subsets": "rtl,ltr,ltr-ext,vietnamese"
			},
			"Baloo Bhaina 2": {
				"category": "display",
				"variants": "400,500,600,700,800",
				"subsets": "ltr,ltr-ext,oriya,vietnamese"
			},
			"Baloo Chettan 2": {
				"category": "display",
				"variants": "400,500,600,700,800",
				"subsets": "ltr,ltr-ext,malayalam,vietnamese"
			},
			"Baloo Da 2": {
				"category": "display",
				"variants": "400,500,600,700,800",
				"subsets": "bengali,ltr,ltr-ext,vietnamese"
			},
			"Baloo Paaji 2": {
				"category": "display",
				"variants": "400,500,600,700,800",
				"subsets": "gurmukhi,ltr,ltr-ext,vietnamese"
			},
			"Baloo Tamma 2": {
				"category": "display",
				"variants": "400,500,600,700,800",
				"subsets": "kannada,ltr,ltr-ext,vietnamese"
			},
			"Baloo Tammudu 2": {
				"category": "display",
				"variants": "400,500,600,700,800",
				"subsets": "ltr,ltr-ext,telugu,vietnamese"
			},
			"Baloo Thambi 2": {
				"category": "display",
				"variants": "400,500,600,700,800",
				"subsets": "ltr,ltr-ext,tamil,vietnamese"
			},
			"Balsamiq Sans": {
				"category": "display",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Balthazar": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Bangers": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Barlow": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Barlow Condensed": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Barlow Semi Condensed": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Barriecito": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Barrio": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Basic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Baskervville": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Battambang": {
				"category": "display",
				"variants": "100,300,400,700,900",
				"subsets": "khmer,ltr"
			},
			"Baumans": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Bayon": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Be Vietnam Pro": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Beau Rivage": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Bebas Neue": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Belgrano": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Bellefair": {
				"category": "serif",
				"variants": "400",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Belleza": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Bellota": {
				"category": "display",
				"variants": "300,300i,400,400i,700,700i",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Bellota Text": {
				"category": "display",
				"variants": "300,300i,400,400i,700,700i",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"BenchNine": {
				"category": "sans-serif",
				"variants": "300,400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Benne": {
				"category": "serif",
				"variants": "400",
				"subsets": "kannada,ltr,ltr-ext"
			},
			"Bentham": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Berkshire Swash": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Besley": {
				"category": "serif",
				"variants": "400,500,600,700,800,900,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Beth Ellen": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Bevan": {
				"category": "display",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"BhuTuka Expanded One": {
				"category": "display",
				"variants": "400",
				"subsets": "gurmukhi,ltr,ltr-ext"
			},
			"Big Shoulders Display": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Big Shoulders Inline Display": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Big Shoulders Inline Text": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Big Shoulders Stencil Display": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Big Shoulders Stencil Text": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Big Shoulders Text": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Bigelow Rules": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Bigshot One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Bilbo": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Bilbo Swash Caps": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"BioRhyme": {
				"category": "serif",
				"variants": "200,300,400,700,800",
				"subsets": "ltr,ltr-ext"
			},
			"BioRhyme Expanded": {
				"category": "serif",
				"variants": "200,300,400,700,800",
				"subsets": "ltr,ltr-ext"
			},
			"Birthstone": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Birthstone Bounce": {
				"category": "handwriting",
				"variants": "400,500",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Biryani": {
				"category": "sans-serif",
				"variants": "200,300,400,600,700,800,900",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Bitter": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Black And White Picture": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Black Han Sans": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Black Ops One": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Blaka": {
				"category": "display",
				"variants": "400",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Blaka Hollow": {
				"category": "display",
				"variants": "400",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Blaka Ink": {
				"category": "display",
				"variants": "400",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Blinker": {
				"category": "sans-serif",
				"variants": "100,200,300,400,600,700,800,900",
				"subsets": "ltr,ltr-ext"
			},
			"Bodoni Moda": {
				"category": "serif",
				"variants": "400,500,600,700,800,900,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Bokor": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Bona Nova": {
				"category": "serif",
				"variants": "400,400i,700",
				"subsets": "cyrillic,cyrillic-ext,greek,hebrew,ltr,ltr-ext,vietnamese"
			},
			"Bonbon": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Bonheur Royale": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Boogaloo": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Bowlby One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Bowlby One SC": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Brawler": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Bree Serif": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Brygada 1918": {
				"category": "serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Bubblegum Sans": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Bubbler One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Buda": {
				"category": "display",
				"variants": "300",
				"subsets": "ltr"
			},
			"Buenard": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Bungee": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Bungee Hairline": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Bungee Inline": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Bungee Outline": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Bungee Shade": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Bungee Spice": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Butcherman": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Butterfly Kids": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Cabin": {
				"category": "sans-serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Cabin Condensed": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Cabin Sketch": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Caesar Dressing": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Cagliostro": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Cairo": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800,900",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Cairo Play": {
				"category": "display",
				"variants": "200,300,400,500,600,700,800,900",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Caladea": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Calistoga": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Calligraffitti": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Cambay": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Cambo": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Candal": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Cantarell": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Cantata One": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Cantora One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Capriola": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Caramel": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Carattere": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Cardo": {
				"category": "serif",
				"variants": "400,400i,700",
				"subsets": "greek,greek-ext,ltr,ltr-ext"
			},
			"Carme": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Carrois Gothic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Carrois Gothic SC": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Carter One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Castoro": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Catamaran": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,tamil"
			},
			"Caudex": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "greek,greek-ext,ltr,ltr-ext"
			},
			"Caveat": {
				"category": "handwriting",
				"variants": "400,500,600,700",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Caveat Brush": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Cedarville Cursive": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Ceviche One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Chakra Petch": {
				"category": "sans-serif",
				"variants": "300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Changa": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Changa One": {
				"category": "display",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"Chango": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Charis SIL": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Charm": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Charmonman": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Chathura": {
				"category": "sans-serif",
				"variants": "100,300,400,700,800",
				"subsets": "ltr,telugu"
			},
			"Chau Philomene One": {
				"category": "sans-serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Chela One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Chelsea Market": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Chenla": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer"
			},
			"Cherish": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Cherry Cream Soda": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Cherry Swash": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Chewy": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Chicle": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Chilanka": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,malayalam"
			},
			"Chivo": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Chivo Mono": {
				"category": "monospace",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Chonburi": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Cinzel": {
				"category": "serif",
				"variants": "400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext"
			},
			"Cinzel Decorative": {
				"category": "display",
				"variants": "400,700,900",
				"subsets": "ltr"
			},
			"Clicker Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Climate Crisis": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Coda": {
				"category": "display",
				"variants": "400,800",
				"subsets": "ltr,ltr-ext"
			},
			"Coda Caption": {
				"category": "sans-serif",
				"variants": "800",
				"subsets": "ltr,ltr-ext"
			},
			"Codystar": {
				"category": "display",
				"variants": "300,400",
				"subsets": "ltr,ltr-ext"
			},
			"Coiny": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,tamil,vietnamese"
			},
			"Combo": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Comfortaa": {
				"category": "display",
				"variants": "300,400,500,600,700",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Comforter": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Comforter Brush": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Comic Neue": {
				"category": "handwriting",
				"variants": "300,300i,400,400i,700,700i",
				"subsets": "ltr"
			},
			"Coming Soon": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Commissioner": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Concert One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Condiment": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Content": {
				"category": "display",
				"variants": "400,700",
				"subsets": "khmer"
			},
			"Contrail One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Convergence": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Cookie": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Copse": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Corben": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Corinthia": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Cormorant": {
				"category": "serif",
				"variants": "300,400,500,600,700,300i,400i,500i,600i,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Cormorant Garamond": {
				"category": "serif",
				"variants": "300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Cormorant Infant": {
				"category": "serif",
				"variants": "300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Cormorant SC": {
				"category": "serif",
				"variants": "300,400,500,600,700",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Cormorant Unicase": {
				"category": "serif",
				"variants": "300,400,500,600,700",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Cormorant Upright": {
				"category": "serif",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Courgette": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Courier Prime": {
				"category": "monospace",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Cousine": {
				"category": "monospace",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,hebrew,ltr,ltr-ext,vietnamese"
			},
			"Coustard": {
				"category": "serif",
				"variants": "400,900",
				"subsets": "ltr"
			},
			"Covered By Your Grace": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Crafty Girls": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Creepster": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Crete Round": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Crimson Pro": {
				"category": "serif",
				"variants": "200,300,400,500,600,700,800,900,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Crimson Text": {
				"category": "serif",
				"variants": "400,400i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Croissant One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Crushed": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Cuprum": {
				"category": "sans-serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Cute Font": {
				"category": "display",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Cutive": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Cutive Mono": {
				"category": "monospace",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"DM Mono": {
				"category": "monospace",
				"variants": "300,300i,400,400i,500,500i",
				"subsets": "ltr,ltr-ext"
			},
			"DM Sans": {
				"category": "sans-serif",
				"variants": "400,400i,500,500i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"DM Serif Display": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"DM Serif Text": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Damion": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Dancing Script": {
				"category": "handwriting",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Dangrek": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Darker Grotesque": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"David Libre": {
				"category": "serif",
				"variants": "400,500,700",
				"subsets": "hebrew,ltr,ltr-ext,vietnamese"
			},
			"Dawning of a New Day": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Days One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Dekko": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Dela Gothic One": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,greek,japanese,ltr,ltr-ext,vietnamese"
			},
			"Delius": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Delius Swash Caps": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Delius Unicase": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Della Respira": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Denk One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Devonshire": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Dhurjati": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Didact Gothic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext"
			},
			"Diplomata": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Diplomata SC": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Do Hyeon": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Dokdo": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Domine": {
				"category": "serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext"
			},
			"Donegal One": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Dongle": {
				"category": "sans-serif",
				"variants": "300,400,700",
				"subsets": "korean,ltr,ltr-ext,vietnamese"
			},
			"Doppio One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Dorsa": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Dosis": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"DotGothic16": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Dr Sugiyama": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Duru Sans": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"DynaPuff": {
				"category": "display",
				"variants": "400,500,600,700",
				"subsets": "cyrillic-ext,ltr,ltr-ext"
			},
			"Dynalight": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"EB Garamond": {
				"category": "serif",
				"variants": "400,500,600,700,800,400i,500i,600i,700i,800i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Eagle Lake": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"East Sea Dokdo": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Eater": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Economica": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Eczar": {
				"category": "serif",
				"variants": "400,500,600,700,800",
				"subsets": "devanagari,greek,greek-ext,ltr,ltr-ext"
			},
			"Edu NSW ACT Foundation": {
				"category": "handwriting",
				"variants": "400,500,600,700",
				"subsets": "ltr"
			},
			"Edu QLD Beginner": {
				"category": "handwriting",
				"variants": "400,500,600,700",
				"subsets": "ltr"
			},
			"Edu SA Beginner": {
				"category": "handwriting",
				"variants": "400,500,600,700",
				"subsets": "ltr"
			},
			"Edu TAS Beginner": {
				"category": "handwriting",
				"variants": "400,500,600,700",
				"subsets": "ltr"
			},
			"Edu VIC WA NT Beginner": {
				"category": "handwriting",
				"variants": "400,500,600,700",
				"subsets": "ltr"
			},
			"El Messiri": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "rtl,cyrillic,ltr,ltr-ext"
			},
			"Electrolize": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Elsie": {
				"category": "display",
				"variants": "400,900",
				"subsets": "ltr,ltr-ext"
			},
			"Elsie Swash Caps": {
				"category": "display",
				"variants": "400,900",
				"subsets": "ltr,ltr-ext"
			},
			"Emblema One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Emilys Candy": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Encode Sans": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Encode Sans Condensed": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Encode Sans Expanded": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Encode Sans SC": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Encode Sans Semi Condensed": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Encode Sans Semi Expanded": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Engagement": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Englebert": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Enriqueta": {
				"category": "serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext"
			},
			"Ephesis": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Epilogue": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Erica One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Esteban": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Estonia": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Euphoria Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Ewert": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Exo": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Exo 2": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Expletus Sans": {
				"category": "display",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Explora": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "cherokee,ltr,ltr-ext,vietnamese"
			},
			"Fahkwang": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Familjen Grotesk": {
				"category": "sans-serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Fanwood Text": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"Farro": {
				"category": "sans-serif",
				"variants": "300,400,500,700",
				"subsets": "ltr,ltr-ext"
			},
			"Farsan": {
				"category": "display",
				"variants": "400",
				"subsets": "gujarati,ltr,ltr-ext,vietnamese"
			},
			"Fascinate": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Fascinate Inline": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Faster One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Fasthand": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Fauna One": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Faustina": {
				"category": "serif",
				"variants": "300,400,500,600,700,800,300i,400i,500i,600i,700i,800i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Federant": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Federo": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Felipa": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Fenix": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Festive": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Figtree": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,800,900,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Finger Paint": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Finlandica": {
				"category": "sans-serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Fira Code": {
				"category": "monospace",
				"variants": "300,400,500,600,700",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext"
			},
			"Fira Mono": {
				"category": "monospace",
				"variants": "400,500,700",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext"
			},
			"Fira Sans": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Fira Sans Condensed": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Fira Sans Extra Condensed": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Fjalla One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Fjord One": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Flamenco": {
				"category": "display",
				"variants": "300,400",
				"subsets": "ltr"
			},
			"Flavors": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Fleur De Leah": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Flow Block": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Flow Circular": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Flow Rounded": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Fondamento": {
				"category": "handwriting",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Fontdiner Swanky": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Forum": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Fragment Mono": {
				"category": "monospace",
				"variants": "400,400i",
				"subsets": "cyrillic-ext,ltr,ltr-ext"
			},
			"Francois One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Frank Ruhl Libre": {
				"category": "serif",
				"variants": "300,400,500,600,700,800,900",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Fraunces": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Freckle Face": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Fredericka the Great": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Fredoka": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Fredoka One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Freehand": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Fresca": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Frijole": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Fruktur": {
				"category": "display",
				"variants": "400,400i",
				"subsets": "cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Fugaz One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Fuggles": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Fuzzy Bubbles": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"GFS Didot": {
				"category": "serif",
				"variants": "400",
				"subsets": "greek"
			},
			"GFS Neohellenic": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "greek"
			},
			"Gabriela": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr"
			},
			"Gaegu": {
				"category": "handwriting",
				"variants": "300,400,700",
				"subsets": "korean,ltr"
			},
			"Gafata": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Gajraj One": {
				"category": "display",
				"variants": "400",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Galada": {
				"category": "display",
				"variants": "400",
				"subsets": "bengali,ltr"
			},
			"Galdeano": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Galindo": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Gamja Flower": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Gantari": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Gayathri": {
				"category": "sans-serif",
				"variants": "100,400,700",
				"subsets": "ltr,malayalam"
			},
			"Gelasio": {
				"category": "serif",
				"variants": "400,400i,500,500i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Gemunu Libre": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,sinhala"
			},
			"Genos": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cherokee,ltr,ltr-ext,vietnamese"
			},
			"Gentium Book Basic": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Gentium Book Plus": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Gentium Plus": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Geo": {
				"category": "sans-serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"Georama": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Geostar": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Geostar Fill": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Germania One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Gideon Roman": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Gidugu": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Gilda Display": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Girassol": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Give You Glory": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Glass Antiqua": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Glegoo": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Gloock": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic-ext,ltr,ltr-ext"
			},
			"Gloria Hallelujah": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Glory": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,100i,200i,300i,400i,500i,600i,700i,800i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Gluten": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Goblin One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Gochi Hand": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Goldman": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Golos Text": {
				"category": "sans-serif",
				"variants": "400,500,600,700,800,900",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Gorditas": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Gothic A1": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "korean,ltr"
			},
			"Gotu": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "devanagari,ltr,ltr-ext,vietnamese"
			},
			"Goudy Bookletter 1911": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Gowun Batang": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "korean,ltr,ltr-ext,vietnamese"
			},
			"Gowun Dodum": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "korean,ltr,ltr-ext,vietnamese"
			},
			"Graduate": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Grand Hotel": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Grandstander": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Grape Nuts": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Gravitas One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Great Vibes": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Grechen Fuemen": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Grenze": {
				"category": "serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Grenze Gotisch": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Grey Qo": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Griffy": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Gruppo": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Gudea": {
				"category": "sans-serif",
				"variants": "400,400i,700",
				"subsets": "ltr,ltr-ext"
			},
			"Gugi": {
				"category": "display",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Gulzar": {
				"category": "serif",
				"variants": "400",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Gupter": {
				"category": "serif",
				"variants": "400,500,700",
				"subsets": "ltr"
			},
			"Gurajada": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Gwendolyn": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Habibi": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Hachi Maru Pop": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Hahmlet": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "korean,ltr,ltr-ext,vietnamese"
			},
			"Halant": {
				"category": "serif",
				"variants": "300,400,500,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Hammersmith One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Hanalei": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Hanalei Fill": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Handlee": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Hanken Grotesk": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Hanuman": {
				"category": "serif",
				"variants": "100,300,400,700,900",
				"subsets": "khmer,ltr"
			},
			"Happy Monkey": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Harmattan": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Headland One": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Heebo": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "hebrew,ltr"
			},
			"Henny Penny": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Hepta Slab": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Herr Von Muellerhoff": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Hi Melody": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Hina Mincho": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext,vietnamese"
			},
			"Hind": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Hind Guntur": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext,telugu"
			},
			"Hind Madurai": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext,tamil"
			},
			"Hind Siliguri": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "bengali,ltr,ltr-ext"
			},
			"Hind Vadodara": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "gujarati,ltr,ltr-ext"
			},
			"Holtwood One SC": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Homemade Apple": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Homenaje": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Hubballi": {
				"category": "display",
				"variants": "400",
				"subsets": "kannada,ltr,ltr-ext"
			},
			"Hurricane": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"IBM Plex Mono": {
				"category": "monospace",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"IBM Plex Sans": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"IBM Plex Sans Arabic": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "rtl,cyrillic-ext,ltr,ltr-ext"
			},
			"IBM Plex Sans Condensed": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"IBM Plex Sans Devanagari": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "cyrillic-ext,devanagari,ltr,ltr-ext"
			},
			"IBM Plex Sans Hebrew": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"IBM Plex Sans JP": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"IBM Plex Sans KR": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "korean,ltr,ltr-ext"
			},
			"IBM Plex Sans Thai": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "cyrillic-ext,ltr,ltr-ext,thai"
			},
			"IBM Plex Sans Thai Looped": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "cyrillic-ext,ltr,ltr-ext,thai"
			},
			"IBM Plex Serif": {
				"category": "serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"IM Fell DW Pica": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"IM Fell DW Pica SC": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"IM Fell Double Pica": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"IM Fell Double Pica SC": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"IM Fell English": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"IM Fell English SC": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"IM Fell French Canon": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"IM Fell French Canon SC": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"IM Fell Great Primer": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"IM Fell Great Primer SC": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Ibarra Real Nova": {
				"category": "serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Iceberg": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Iceland": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Imbue": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Imperial Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Imprima": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Inconsolata": {
				"category": "monospace",
				"variants": "200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Inder": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Indie Flower": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Ingrid Darling": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Inika": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Inknut Antiqua": {
				"category": "serif",
				"variants": "300,400,500,600,700,800,900",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Inria Sans": {
				"category": "sans-serif",
				"variants": "300,300i,400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Inria Serif": {
				"category": "serif",
				"variants": "300,300i,400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Inspiration": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Inter": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Inter Tight": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Irish Grover": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Island Moments": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Istok Web": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Italiana": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Italianno": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Itim": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Jacques Francois": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Jacques Francois Shadow": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Jaldi": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"JetBrains Mono": {
				"category": "monospace",
				"variants": "100,200,300,400,500,600,700,800,100i,200i,300i,400i,500i,600i,700i,800i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Jim Nightshade": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Joan": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Jockey One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Jolly Lodger": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Jomhuria": {
				"category": "display",
				"variants": "400",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Jomolhari": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,tibetan"
			},
			"Josefin Sans": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,100i,200i,300i,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Josefin Slab": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,100i,200i,300i,400i,500i,600i,700i",
				"subsets": "ltr"
			},
			"Jost": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Joti One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Jua": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Judson": {
				"category": "serif",
				"variants": "400,400i,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Julee": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Julius Sans One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Junge": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Jura": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,kayah-li,ltr,ltr-ext,vietnamese"
			},
			"Just Another Hand": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Just Me Again Down Here": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"K2D": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Kadwa": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "devanagari,ltr"
			},
			"Kaisei Decol": {
				"category": "serif",
				"variants": "400,500,700",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Kaisei HarunoUmi": {
				"category": "serif",
				"variants": "400,500,700",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Kaisei Opti": {
				"category": "serif",
				"variants": "400,500,700",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Kaisei Tokumin": {
				"category": "serif",
				"variants": "400,500,700,800",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Kalam": {
				"category": "handwriting",
				"variants": "300,400,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Kameron": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Kanit": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Kantumruy": {
				"category": "sans-serif",
				"variants": "300,400,700",
				"subsets": "khmer"
			},
			"Kantumruy Pro": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,100i,200i,300i,400i,500i,600i,700i",
				"subsets": "khmer,ltr,ltr-ext"
			},
			"Karantina": {
				"category": "display",
				"variants": "300,400,700",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Karla": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800,200i,300i,400i,500i,600i,700i,800i",
				"subsets": "ltr,ltr-ext"
			},
			"Karma": {
				"category": "serif",
				"variants": "300,400,500,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Katibeh": {
				"category": "display",
				"variants": "400",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Kaushan Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Kavivanar": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,tamil"
			},
			"Kavoon": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Kdam Thmor Pro": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "khmer,ltr,ltr-ext"
			},
			"Keania One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Kelly Slab": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Kenia": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Khand": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Khmer": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer"
			},
			"Khula": {
				"category": "sans-serif",
				"variants": "300,400,600,700,800",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Kings": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Kirang Haerang": {
				"category": "display",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Kite One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Kiwi Maru": {
				"category": "serif",
				"variants": "300,400,500",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Klee One": {
				"category": "handwriting",
				"variants": "400,600",
				"subsets": "cyrillic,greek-ext,japanese,ltr,ltr-ext"
			},
			"Knewave": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"KoHo": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Kodchasan": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Koh Santepheap": {
				"category": "display",
				"variants": "100,300,400,700,900",
				"subsets": "khmer,ltr"
			},
			"Kolker Brush": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Kosugi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Kosugi Maru": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Kotta One": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Koulen": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Kranky": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Kreon": {
				"category": "serif",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext"
			},
			"Kristi": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Krona One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Krub": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Kufam": {
				"category": "sans-serif",
				"variants": "400,500,600,700,800,900,400i,500i,600i,700i,800i,900i",
				"subsets": "rtl,ltr,ltr-ext,vietnamese"
			},
			"Kulim Park": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Kumar One": {
				"category": "display",
				"variants": "400",
				"subsets": "gujarati,ltr,ltr-ext"
			},
			"Kumar One Outline": {
				"category": "display",
				"variants": "400",
				"subsets": "gujarati,ltr,ltr-ext"
			},
			"Kumbh Sans": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,math"
			},
			"Kurale": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,devanagari,ltr,ltr-ext"
			},
			"La Belle Aurore": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Labrada": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Lacquer": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Laila": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Lakki Reddy": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Lalezar": {
				"category": "display",
				"variants": "400",
				"subsets": "rtl,ltr,ltr-ext,vietnamese"
			},
			"Lancelot": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Langar": {
				"category": "display",
				"variants": "400",
				"subsets": "gurmukhi,ltr,ltr-ext"
			},
			"Lateef": {
				"category": "serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Lato": {
				"category": "sans-serif",
				"variants": "100,100i,300,300i,400,400i,700,700i,900,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Lavishly Yours": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"League Gothic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"League Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"League Spartan": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Leckerli One": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Ledger": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Lekton": {
				"category": "sans-serif",
				"variants": "400,400i,700",
				"subsets": "ltr,ltr-ext"
			},
			"Lemon": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Lemonada": {
				"category": "display",
				"variants": "300,400,500,600,700",
				"subsets": "rtl,ltr,ltr-ext,vietnamese"
			},
			"Lexend": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Lexend Deca": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Lexend Exa": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Lexend Giga": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Lexend Mega": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Lexend Peta": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Lexend Tera": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Lexend Zetta": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Libre Barcode 128": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Libre Barcode 128 Text": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Libre Barcode 39": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Libre Barcode 39 Extended": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Libre Barcode 39 Extended Text": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Libre Barcode 39 Text": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Libre Barcode EAN13 Text": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Libre Baskerville": {
				"category": "serif",
				"variants": "400,400i,700",
				"subsets": "ltr,ltr-ext"
			},
			"Libre Bodoni": {
				"category": "serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Libre Caslon Display": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Libre Caslon Text": {
				"category": "serif",
				"variants": "400,400i,700",
				"subsets": "ltr,ltr-ext"
			},
			"Libre Franklin": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Licorice": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Life Savers": {
				"category": "display",
				"variants": "400,700,800",
				"subsets": "ltr,ltr-ext"
			},
			"Lilita One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Lily Script One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Limelight": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Linden Hill": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"Literata": {
				"category": "serif",
				"variants": "200,300,400,500,600,700,800,900,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Liu Jian Mao Cao": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "chinese-simplified,ltr"
			},
			"Livvic": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,900,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Lobster": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Lobster Two": {
				"category": "display",
				"variants": "400,400i,700,700i",
				"subsets": "ltr"
			},
			"Londrina Outline": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Londrina Shadow": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Londrina Sketch": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Londrina Solid": {
				"category": "display",
				"variants": "100,300,400,900",
				"subsets": "ltr"
			},
			"Long Cang": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "chinese-simplified,ltr"
			},
			"Lora": {
				"category": "serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Love Light": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Love Ya Like A Sister": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Loved by the King": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Lovers Quarrel": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Luckiest Guy": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Lusitana": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Lustria": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Luxurious Roman": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Luxurious Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"M PLUS 1": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "japanese,ltr,ltr-ext,vietnamese"
			},
			"M PLUS 1 Code": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "japanese,ltr,ltr-ext,vietnamese"
			},
			"M PLUS 1p": {
				"category": "sans-serif",
				"variants": "100,300,400,500,700,800,900",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,hebrew,japanese,ltr,ltr-ext,vietnamese"
			},
			"M PLUS 2": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "japanese,ltr,ltr-ext,vietnamese"
			},
			"M PLUS Code ltr": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"M PLUS Rounded 1c": {
				"category": "sans-serif",
				"variants": "100,300,400,500,700,800,900",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,hebrew,japanese,ltr,ltr-ext,vietnamese"
			},
			"Ma Shan Zheng": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "chinese-simplified,ltr"
			},
			"Macondo": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Macondo Swash Caps": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Mada": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,900",
				"subsets": "rtl,ltr"
			},
			"Magra": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Maiden Orange": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Maitree": {
				"category": "serif",
				"variants": "200,300,400,500,600,700",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Major Mono Display": {
				"category": "monospace",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Mako": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Mali": {
				"category": "handwriting",
				"variants": "200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Mallanna": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Mandali": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Manjari": {
				"category": "sans-serif",
				"variants": "100,400,700",
				"subsets": "ltr,ltr-ext,malayalam"
			},
			"Manrope": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Mansalva": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "greek,ltr,ltr-ext,vietnamese"
			},
			"Manuale": {
				"category": "serif",
				"variants": "300,400,500,600,700,800,300i,400i,500i,600i,700i,800i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Marcellus": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Marcellus SC": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Marck Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Margarine": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Marhey": {
				"category": "display",
				"variants": "300,400,500,600,700",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Markazi Text": {
				"category": "serif",
				"variants": "400,500,600,700",
				"subsets": "rtl,ltr,ltr-ext,vietnamese"
			},
			"Marko One": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Marmelad": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Martel": {
				"category": "serif",
				"variants": "200,300,400,600,700,800,900",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Martel Sans": {
				"category": "sans-serif",
				"variants": "200,300,400,600,700,800,900",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Martian Mono": {
				"category": "monospace",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Marvel": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr"
			},
			"Mate": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"Mate SC": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Material Icons": {
				"category": "monospace",
				"variants": "400",
				"subsets": "ltr"
			},
			"Material Icons Outlined": {
				"category": "monospace",
				"variants": "400",
				"subsets": "ltr"
			},
			"Material Icons Sharp": {
				"category": "monospace",
				"variants": "400",
				"subsets": "ltr"
			},
			"Material Icons Two Tone": {
				"category": "monospace",
				"variants": "400",
				"subsets": "ltr"
			},
			"Material Symbols Outlined": {
				"category": "monospace",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "ltr"
			},
			"Material Symbols Rounded": {
				"category": "monospace",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "ltr"
			},
			"Material Symbols Sharp": {
				"category": "monospace",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "ltr"
			},
			"Maven Pro": {
				"category": "sans-serif",
				"variants": "400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"McLaren": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Mea Culpa": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Meddon": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"MedievalSharp": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Medula One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Meera Inimai": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,tamil"
			},
			"Megrim": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Meie Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Meow Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Merienda": {
				"category": "handwriting",
				"variants": "300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Merienda One": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Merriweather": {
				"category": "serif",
				"variants": "300,300i,400,400i,700,700i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Merriweather Sans": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,800,300i,400i,500i,600i,700i,800i",
				"subsets": "cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Metal": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Metal Mania": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Metamorphous": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Metrophobic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Michroma": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Milonga": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Miltonian": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Miltonian Tattoo": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Mina": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "bengali,ltr,ltr-ext"
			},
			"Mingzat": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,lepcha"
			},
			"Miniver": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Miriam Libre": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Mirza": {
				"category": "display",
				"variants": "400,500,600,700",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Miss Fajardose": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Mitr": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Mochiy Pop One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "japanese,ltr"
			},
			"Mochiy Pop P One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "japanese,ltr"
			},
			"Modak": {
				"category": "display",
				"variants": "400",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Modern Antiqua": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Mogra": {
				"category": "display",
				"variants": "400",
				"subsets": "gujarati,ltr,ltr-ext"
			},
			"Mohave": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,300i,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Molengo": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Molle": {
				"category": "handwriting",
				"variants": "400i",
				"subsets": "ltr,ltr-ext"
			},
			"Monda": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Monofett": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Monoton": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Monsieur La Doulaise": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Montaga": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Montagu Slab": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"MonteCarlo": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Montez": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Montserrat": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Montserrat Alternates": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Montserrat Subrayada": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Moo Lah Lah": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Moon Dance": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Moul": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Moulpali": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Mountains of Christmas": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Mouse Memoirs": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Mr Bedfort": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Mr Dafoe": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Mr De Haviland": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Mrs Saint Delafield": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Mrs Sheppards": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Ms Madi": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Mukta": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Mukta Mahee": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "gurmukhi,ltr,ltr-ext"
			},
			"Mukta Malar": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,tamil"
			},
			"Mukta Vaani": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "gujarati,ltr,ltr-ext"
			},
			"Mulish": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800,900,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Murecho": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "cyrillic,cyrillic-ext,greek,japanese,ltr,ltr-ext"
			},
			"MuseoModerno": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"My Soul": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Mynerve": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "greek,ltr,ltr-ext,vietnamese"
			},
			"Mystery Quest": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"NTR": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Nabla": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic-ext,ltr,ltr-ext,math,vietnamese"
			},
			"Nanum Brush Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Nanum Gothic": {
				"category": "sans-serif",
				"variants": "400,700,800",
				"subsets": "korean,ltr"
			},
			"Nanum Gothic Coding": {
				"category": "monospace",
				"variants": "400,700",
				"subsets": "korean,ltr"
			},
			"Nanum Myeongjo": {
				"category": "serif",
				"variants": "400,700,800",
				"subsets": "korean,ltr"
			},
			"Nanum Pen Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Neonderthaw": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Nerko One": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Neucha": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "cyrillic,ltr"
			},
			"Neuton": {
				"category": "serif",
				"variants": "200,300,400,400i,700,800",
				"subsets": "ltr,ltr-ext"
			},
			"New Rocker": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"New Tegomin": {
				"category": "serif",
				"variants": "400",
				"subsets": "japanese,ltr,ltr-ext"
			},
			"News Cycle": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Newsreader": {
				"category": "serif",
				"variants": "200,300,400,500,600,700,800,200i,300i,400i,500i,600i,700i,800i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Niconne": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Niramit": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Nixie One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Nobile": {
				"category": "sans-serif",
				"variants": "400,400i,500,500i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Nokora": {
				"category": "sans-serif",
				"variants": "100,300,400,700,900",
				"subsets": "khmer,ltr"
			},
			"Norican": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Nosifer": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Notable": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Nothing You Could Do": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Noticia Text": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Noto Color Emoji": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "emoji"
			},
			"Noto Emoji": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "emoji"
			},
			"Noto Kufi Arabic": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "rtl"
			},
			"Noto Music": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,music"
			},
			"Noto Naskh Arabic": {
				"category": "serif",
				"variants": "400,500,600,700",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Noto Nastaliq Urdu": {
				"category": "serif",
				"variants": "400,500,600,700",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Noto Rashi Hebrew": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Noto Sans": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,devanagari,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Noto Sans Adlam": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "adlam,ltr,ltr-ext"
			},
			"Noto Sans Adlam Unjoined": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "adlam,ltr,ltr-ext"
			},
			"Noto Sans Anatolian Hieroglyphs": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "anatolian-hieroglyphs"
			},
			"Noto Sans Arabic": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "rtl"
			},
			"Noto Sans Armenian": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "armenian,ltr,ltr-ext"
			},
			"Noto Sans Avestan": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "avestan,ltr,ltr-ext"
			},
			"Noto Sans Balinese": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "balinese,ltr,ltr-ext"
			},
			"Noto Sans Bamum": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "bamum,ltr,ltr-ext"
			},
			"Noto Sans Bassa Vah": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "bassa-vah,ltr,ltr-ext"
			},
			"Noto Sans Batak": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "batak,ltr,ltr-ext"
			},
			"Noto Sans Bengali": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "bengali,ltr,ltr-ext"
			},
			"Noto Sans Bhaiksuki": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "bhaiksuki"
			},
			"Noto Sans Brahmi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "brahmi"
			},
			"Noto Sans Buginese": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "buginese,ltr,ltr-ext"
			},
			"Noto Sans Buhid": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "buhid,ltr,ltr-ext"
			},
			"Noto Sans Canadian Aboriginal": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "canadian-aboriginal,ltr,ltr-ext"
			},
			"Noto Sans Carian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "carian"
			},
			"Noto Sans Caucasian Albanian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "caucasian-albanian"
			},
			"Noto Sans Chakma": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "chakma,ltr,ltr-ext"
			},
			"Noto Sans Cham": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "cham,ltr,ltr-ext"
			},
			"Noto Sans Cherokee": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "cherokee,ltr,ltr-ext"
			},
			"Noto Sans Coptic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "coptic,ltr,ltr-ext"
			},
			"Noto Sans Cuneiform": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cuneiform"
			},
			"Noto Sans Cypriot": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cypriot"
			},
			"Noto Sans Deseret": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "deseret"
			},
			"Noto Sans Devanagari": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Noto Sans Display": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Noto Sans Duployan": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "duployan"
			},
			"Noto Sans Egyptian Hieroglyphs": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "egyptian-hieroglyphs"
			},
			"Noto Sans Elbasan": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "elbasan"
			},
			"Noto Sans Elymaic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "elymaic"
			},
			"Noto Sans Ethiopic": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ethiopic,ltr,ltr-ext"
			},
			"Noto Sans Georgian": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "georgian,ltr,ltr-ext"
			},
			"Noto Sans Glagolitic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "glagolitic"
			},
			"Noto Sans Gothic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "gothic"
			},
			"Noto Sans Grantha": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "grantha,ltr,ltr-ext"
			},
			"Noto Sans Gujarati": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "gujarati,ltr,ltr-ext"
			},
			"Noto Sans Gunjala Gondi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "gunjala-gondi"
			},
			"Noto Sans Gurmukhi": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "gurmukhi,ltr,ltr-ext"
			},
			"Noto Sans HK": {
				"category": "sans-serif",
				"variants": "100,300,400,500,700,900",
				"subsets": "chinese-hongkong,ltr"
			},
			"Noto Sans Hanifi Rohingya": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "hanifi-rohingya,ltr,ltr-ext"
			},
			"Noto Sans Hanunoo": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "hanunoo,ltr,ltr-ext"
			},
			"Noto Sans Hatran": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "hatran"
			},
			"Noto Sans Hebrew": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Noto Sans Imperial Aramaic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "imperial-aramaic"
			},
			"Noto Sans Indic Siyaq Numbers": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "indic-siyaq-numbers"
			},
			"Noto Sans Inscriptional Pahlavi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "inscriptional-pahlavi"
			},
			"Noto Sans Inscriptional Parthian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "inscriptional-parthian"
			},
			"Noto Sans JP": {
				"category": "sans-serif",
				"variants": "100,300,400,500,700,900",
				"subsets": "japanese,ltr"
			},
			"Noto Sans Javanese": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "javanese,ltr,ltr-ext"
			},
			"Noto Sans KR": {
				"category": "sans-serif",
				"variants": "100,300,400,500,700,900",
				"subsets": "korean,ltr"
			},
			"Noto Sans Kaithi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "kaithi"
			},
			"Noto Sans Kannada": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "kannada,ltr,ltr-ext"
			},
			"Noto Sans Kayah Li": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "kayah-li,ltr,ltr-ext"
			},
			"Noto Sans Kharoshthi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "kharoshthi"
			},
			"Noto Sans Khmer": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "khmer,ltr,ltr-ext"
			},
			"Noto Sans Khojki": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "khojki,ltr,ltr-ext"
			},
			"Noto Sans Khudawadi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "khudawadi"
			},
			"Noto Sans Lao": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "lao,ltr,ltr-ext"
			},
			"Noto Sans Lao Looped": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "lao,ltr,ltr-ext"
			},
			"Noto Sans Lepcha": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,lepcha"
			},
			"Noto Sans Limbu": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,limbu"
			},
			"Noto Sans Linear A": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "linear-a"
			},
			"Noto Sans Linear B": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "linear-b"
			},
			"Noto Sans Lisu": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,lisu"
			},
			"Noto Sans Lycian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "lycian"
			},
			"Noto Sans Lydian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "lydian"
			},
			"Noto Sans Mahajani": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "mahajani"
			},
			"Noto Sans Malayalam": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,malayalam"
			},
			"Noto Sans Mandaic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "mandaic"
			},
			"Noto Sans Manichaean": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "manichaean"
			},
			"Noto Sans Marchen": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "marchen"
			},
			"Noto Sans Masaram Gondi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,masaram-gondi"
			},
			"Noto Sans Math": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "math"
			},
			"Noto Sans Mayan Numerals": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "mayan-numerals"
			},
			"Noto Sans Medefaidrin": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,medefaidrin"
			},
			"Noto Sans Meetei Mayek": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,meetei-mayek"
			},
			"Noto Sans Mende Kikakui": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,mende-kikakui"
			},
			"Noto Sans Meroitic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "meroitic"
			},
			"Noto Sans Miao": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,miao"
			},
			"Noto Sans Modi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,modi"
			},
			"Noto Sans Mongolian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,mongolian"
			},
			"Noto Sans Mono": {
				"category": "monospace",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Noto Sans Mro": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,mro"
			},
			"Noto Sans Multani": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,multani"
			},
			"Noto Sans Myanmar": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "myanmar"
			},
			"Noto Sans NKo": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,nko"
			},
			"Noto Sans Nabataean": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "nabataean"
			},
			"Noto Sans New Tai Lue": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,new-tai-lue"
			},
			"Noto Sans Newa": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,newa"
			},
			"Noto Sans Nushu": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "nushu"
			},
			"Noto Sans Ogham": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ogham"
			},
			"Noto Sans Ol Chiki": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,ol-chiki"
			},
			"Noto Sans Old Hungarian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "old-hungarian"
			},
			"Noto Sans Old Italic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "old-italic"
			},
			"Noto Sans Old North Arabian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "old-north-arabian"
			},
			"Noto Sans Old Permic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "old-permic"
			},
			"Noto Sans Old Persian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "old-persian"
			},
			"Noto Sans Old Sogdian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "old-sogdian"
			},
			"Noto Sans Old South Arabian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "old-south-arabian"
			},
			"Noto Sans Old Turkic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "old-turkic"
			},
			"Noto Sans Oriya": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,oriya"
			},
			"Noto Sans Osage": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,osage"
			},
			"Noto Sans Osmanya": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,osmanya"
			},
			"Noto Sans Pahawh Hmong": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,pahawh-hmong"
			},
			"Noto Sans Palmyrene": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "palmyrene"
			},
			"Noto Sans Pau Cin Hau": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,pau-cin-hau"
			},
			"Noto Sans Phags Pa": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "phags-pa"
			},
			"Noto Sans Phoenician": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "phoenician"
			},
			"Noto Sans Psalter Pahlavi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "psalter-pahlavi"
			},
			"Noto Sans Rejang": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,rejang"
			},
			"Noto Sans Runic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "runic"
			},
			"Noto Sans SC": {
				"category": "sans-serif",
				"variants": "100,300,400,500,700,900",
				"subsets": "chinese-simplified,ltr"
			},
			"Noto Sans Samaritan": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "samaritan"
			},
			"Noto Sans Saurashtra": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,saurashtra"
			},
			"Noto Sans Sharada": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,sharada"
			},
			"Noto Sans Shavian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "shavian"
			},
			"Noto Sans Siddham": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,siddham"
			},
			"Noto Sans SignWriting": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,signwriting"
			},
			"Noto Sans Sinhala": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,sinhala"
			},
			"Noto Sans Sogdian": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "sogdian"
			},
			"Noto Sans Sora Sompeng": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,sora-sompeng"
			},
			"Noto Sans Soyombo": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "soyombo"
			},
			"Noto Sans Sundanese": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,sundanese"
			},
			"Noto Sans Syloti Nagri": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,syloti-nagri"
			},
			"Noto Sans Symbols": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,symbols"
			},
			"Noto Sans Symbols 2": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,symbols"
			},
			"Noto Sans Syriac": {
				"category": "sans-serif",
				"variants": "100,400,900",
				"subsets": "syriac"
			},
			"Noto Sans TC": {
				"category": "sans-serif",
				"variants": "100,300,400,500,700,900",
				"subsets": "chinese-traditional,ltr"
			},
			"Noto Sans Tagalog": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,tagalog"
			},
			"Noto Sans Tagbanwa": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,tagbanwa"
			},
			"Noto Sans Tai Le": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,tai-le"
			},
			"Noto Sans Tai Tham": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,tai-tham"
			},
			"Noto Sans Tai Viet": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,tai-viet"
			},
			"Noto Sans Takri": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,takri"
			},
			"Noto Sans Tamil": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,tamil"
			},
			"Noto Sans Tamil Supplement": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "tamil-supplement"
			},
			"Noto Sans Tangsa": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,tangsa"
			},
			"Noto Sans Telugu": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,telugu"
			},
			"Noto Sans Thaana": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,thaana"
			},
			"Noto Sans Thai": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,thai"
			},
			"Noto Sans Thai Looped": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "thai"
			},
			"Noto Sans Tifinagh": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,tifinagh"
			},
			"Noto Sans Tirhuta": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "tirhuta"
			},
			"Noto Sans Ugaritic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ugaritic"
			},
			"Noto Sans Vai": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vai"
			},
			"Noto Sans Wancho": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,wancho"
			},
			"Noto Sans Warang Citi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,warang-citi"
			},
			"Noto Sans Yi": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,yi"
			},
			"Noto Sans Zanabazar Square": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,zanabazar-square"
			},
			"Noto Serif": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Noto Serif Ahom": {
				"category": "serif",
				"variants": "400",
				"subsets": "ahom,ltr,ltr-ext"
			},
			"Noto Serif Armenian": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "armenian,ltr,ltr-ext"
			},
			"Noto Serif Balinese": {
				"category": "serif",
				"variants": "400",
				"subsets": "balinese,ltr,ltr-ext"
			},
			"Noto Serif Bengali": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "bengali,ltr,ltr-ext"
			},
			"Noto Serif Devanagari": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Noto Serif Display": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Noto Serif Dogra": {
				"category": "serif",
				"variants": "400",
				"subsets": "dogra"
			},
			"Noto Serif Ethiopic": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ethiopic,ltr,ltr-ext"
			},
			"Noto Serif Georgian": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "georgian,ltr,ltr-ext"
			},
			"Noto Serif Grantha": {
				"category": "serif",
				"variants": "400",
				"subsets": "grantha,ltr,ltr-ext"
			},
			"Noto Serif Gujarati": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "gujarati,ltr,ltr-ext"
			},
			"Noto Serif Gurmukhi": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "gurmukhi,ltr,ltr-ext"
			},
			"Noto Serif HK": {
				"category": "serif",
				"variants": "200,300,400,500,600,700,800,900",
				"subsets": "chinese-hongkong,cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Noto Serif Hebrew": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Noto Serif JP": {
				"category": "serif",
				"variants": "200,300,400,500,600,700,900",
				"subsets": "japanese,ltr"
			},
			"Noto Serif KR": {
				"category": "serif",
				"variants": "200,300,400,500,600,700,900",
				"subsets": "korean,ltr"
			},
			"Noto Serif Kannada": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "kannada,ltr,ltr-ext"
			},
			"Noto Serif Khmer": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "khmer,ltr,ltr-ext"
			},
			"Noto Serif Khojki": {
				"category": "serif",
				"variants": "400,500,600,700",
				"subsets": "khojki,ltr,ltr-ext"
			},
			"Noto Serif Lao": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "lao,ltr,ltr-ext"
			},
			"Noto Serif Malayalam": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,malayalam"
			},
			"Noto Serif Myanmar": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "myanmar"
			},
			"Noto Serif NP Hmong": {
				"category": "serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,nyiakeng-puachue-hmong"
			},
			"Noto Serif Oriya": {
				"category": "serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,oriya"
			},
			"Noto Serif SC": {
				"category": "serif",
				"variants": "200,300,400,500,600,700,900",
				"subsets": "chinese-simplified,ltr"
			},
			"Noto Serif Sinhala": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,sinhala"
			},
			"Noto Serif TC": {
				"category": "serif",
				"variants": "200,300,400,500,600,700,900",
				"subsets": "chinese-traditional,ltr"
			},
			"Noto Serif Tamil": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,tamil"
			},
			"Noto Serif Tangut": {
				"category": "serif",
				"variants": "400",
				"subsets": "tangut"
			},
			"Noto Serif Telugu": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,telugu"
			},
			"Noto Serif Thai": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,thai"
			},
			"Noto Serif Tibetan": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,tibetan"
			},
			"Noto Serif Toto": {
				"category": "serif",
				"variants": "400,500,600,700",
				"subsets": "ltr,ltr-ext,toto"
			},
			"Noto Serif Yezidi": {
				"category": "serif",
				"variants": "400,500,600,700",
				"subsets": "yezidi"
			},
			"Noto Traditional Nushu": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "nushu"
			},
			"Nova Cut": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Nova Flat": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Nova Mono": {
				"category": "monospace",
				"variants": "400",
				"subsets": "greek,ltr"
			},
			"Nova Oval": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Nova Round": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Nova Script": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Nova Slim": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Nova Square": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Numans": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Nunito": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800,900,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Nunito Sans": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Nuosu SIL": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,yi"
			},
			"Odibee Sans": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Odor Mean Chey": {
				"category": "serif",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Offside": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Oi": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,tamil,vietnamese"
			},
			"Old Standard TT": {
				"category": "serif",
				"variants": "400,400i,700",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Oldenburg": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Ole": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Oleo Script": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Oleo Script Swash Caps": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Oooh Baby": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Open Sans": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,800,300i,400i,500i,600i,700i,800i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,hebrew,ltr,ltr-ext,vietnamese"
			},
			"Oranienbaum": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Orbitron": {
				"category": "sans-serif",
				"variants": "400,500,600,700,800,900",
				"subsets": "ltr"
			},
			"Oregano": {
				"category": "display",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Orelega One": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Orienta": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Original Surfer": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Oswald": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Outfit": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr"
			},
			"Over the Rainbow": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Overlock": {
				"category": "display",
				"variants": "400,400i,700,700i,900,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Overlock SC": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Overpass": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Overpass Mono": {
				"category": "monospace",
				"variants": "300,400,500,600,700",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Ovo": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Oxanium": {
				"category": "display",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext"
			},
			"Oxygen": {
				"category": "sans-serif",
				"variants": "300,400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Oxygen Mono": {
				"category": "monospace",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"PT Mono": {
				"category": "monospace",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"PT Sans": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"PT Sans Caption": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"PT Sans Narrow": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"PT Serif": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"PT Serif Caption": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Pacifico": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Padauk": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,myanmar"
			},
			"Padyakke Expanded One": {
				"category": "display",
				"variants": "400",
				"subsets": "kannada,ltr,ltr-ext"
			},
			"Palanquin": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Palanquin Dark": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Pangolin": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Paprika": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Parisienne": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Passero One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Passion One": {
				"category": "display",
				"variants": "400,700,900",
				"subsets": "ltr,ltr-ext"
			},
			"Passions Conflict": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Pathway Gothic One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Patrick Hand": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Patrick Hand SC": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Pattaya": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext,thai,vietnamese"
			},
			"Patua One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Pavanam": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,tamil"
			},
			"Paytone One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Peddana": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Peralta": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Permanent Marker": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Petemoss": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Petit Formal Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Petrona": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Philosopher": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,vietnamese"
			},
			"Phudu": {
				"category": "display",
				"variants": "300,400,500,600,700,800,900",
				"subsets": "cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Piazzolla": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Piedra": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Pinyon Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Pirata One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Plaster": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Play": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Playball": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Playfair Display": {
				"category": "serif",
				"variants": "400,500,600,700,800,900,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Playfair Display SC": {
				"category": "serif",
				"variants": "400,400i,700,700i,900,900i",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Plus Jakarta Sans": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800,200i,300i,400i,500i,600i,700i,800i",
				"subsets": "cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Podkova": {
				"category": "serif",
				"variants": "400,500,600,700,800",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Poiret One": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Poller One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Poly": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr"
			},
			"Pompiere": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Pontano Sans": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Poor Story": {
				"category": "display",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Poppins": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Port Lligat Sans": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Port Lligat Slab": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Potta One": {
				"category": "display",
				"variants": "400",
				"subsets": "japanese,ltr,ltr-ext,vietnamese"
			},
			"Pragati Narrow": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Praise": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Prata": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,vietnamese"
			},
			"Preahvihear": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Press Start 2P": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext"
			},
			"Pridi": {
				"category": "serif",
				"variants": "200,300,400,500,600,700",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Princess Sofia": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Prociono": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Prompt": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Prosto One": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Proza Libre": {
				"category": "sans-serif",
				"variants": "400,400i,500,500i,600,600i,700,700i,800,800i",
				"subsets": "ltr,ltr-ext"
			},
			"Public Sans": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Puppies Play": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Puritan": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr"
			},
			"Purple Purse": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Qahiri": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "rtl,ltr"
			},
			"Quando": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Quantico": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr"
			},
			"Quattrocento": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Quattrocento Sans": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Questrial": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Quicksand": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Quintessential": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Qwigley": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Qwitcher Grypen": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Racing Sans One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Radio Canada": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,300i,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Radley": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Rajdhani": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Rakkas": {
				"category": "display",
				"variants": "400",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Raleway": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Raleway Dots": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Ramabhadra": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Ramaraja": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Rambla": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Rammetto One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Rampart One": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Ranchers": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Rancho": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Ranga": {
				"category": "display",
				"variants": "400,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Rasa": {
				"category": "serif",
				"variants": "300,400,500,600,700,300i,400i,500i,600i,700i",
				"subsets": "gujarati,ltr,ltr-ext,vietnamese"
			},
			"Rationale": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Ravi Prakash": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Readex Pro": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700",
				"subsets": "rtl,ltr,ltr-ext,vietnamese"
			},
			"Recursive": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,800,900",
				"subsets": "cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Red Hat Display": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,800,900,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Red Hat Mono": {
				"category": "monospace",
				"variants": "300,400,500,600,700,300i,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Red Hat Text": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,300i,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Red Rose": {
				"category": "display",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Redacted": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Redacted Script": {
				"category": "display",
				"variants": "300,400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Redressed": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Reem Kufi": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "rtl,ltr,ltr-ext,vietnamese"
			},
			"Reem Kufi Fun": {
				"category": "sans-serif",
				"variants": "400,500,600,700",
				"subsets": "rtl,ltr,ltr-ext,vietnamese"
			},
			"Reem Kufi Ink": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "rtl,ltr,ltr-ext,vietnamese"
			},
			"Reenie Beanie": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Reggae One": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Revalia": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Rhodium Libre": {
				"category": "serif",
				"variants": "400",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Ribeye": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Ribeye Marrow": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Righteous": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Risque": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Road Rage": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Roboto": {
				"category": "sans-serif",
				"variants": "100,100i,300,300i,400,400i,500,500i,700,700i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Roboto Condensed": {
				"category": "sans-serif",
				"variants": "300,300i,400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Roboto Flex": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Roboto Mono": {
				"category": "monospace",
				"variants": "100,200,300,400,500,600,700,100i,200i,300i,400i,500i,600i,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Roboto Serif": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Roboto Slab": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Rochester": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Rock Salt": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"RocknRoll One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Rokkitt": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Romanesco": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Ropa Sans": {
				"category": "sans-serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Rosario": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,300i,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Rosarivo": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Rouge Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Rowdies": {
				"category": "display",
				"variants": "300,400,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Rozha One": {
				"category": "serif",
				"variants": "400",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Rubik": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700,800,900,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik 80s Fade": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Beastly": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Bubbles": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Burned": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Dirt": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Distressed": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Gemstones": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Glitch": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Iso": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Marker Hatch": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Maze": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Microbe": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Mono One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Rubik Moonrocks": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Puddles": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Spray Paint": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Storm": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Vinyl": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Rubik Wet Paint": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,hebrew,ltr,ltr-ext"
			},
			"Ruda": {
				"category": "sans-serif",
				"variants": "400,500,600,700,800,900",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Rufina": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Ruge Boogie": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Ruluko": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Rum Raisin": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Ruslan Display": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Russo One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Ruthie": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Rye": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"STIX Two Text": {
				"category": "serif",
				"variants": "400,500,600,700,400i,500i,600i,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Sacramento": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Sahitya": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "devanagari,ltr"
			},
			"Sail": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Saira": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Saira Condensed": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Saira Extra Condensed": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Saira Semi Condensed": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Saira Stencil One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Salsa": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Sanchez": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Sancreek": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Sansita": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Sansita Swashed": {
				"category": "display",
				"variants": "300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Sarabun": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Sarala": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Sarina": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Sarpanch": {
				"category": "sans-serif",
				"variants": "400,500,600,700,800,900",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Sassy Frass": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Satisfy": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Sawarabi Gothic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext,vietnamese"
			},
			"Sawarabi Mincho": {
				"category": "serif",
				"variants": "400",
				"subsets": "japanese,ltr,ltr-ext"
			},
			"Scada": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext"
			},
			"Scheherazade New": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Schoolbell": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Scope One": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Seaweed Script": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Secular One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Sedgwick Ave": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Sedgwick Ave Display": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Sen": {
				"category": "sans-serif",
				"variants": "400,700,800",
				"subsets": "ltr,ltr-ext"
			},
			"Send Flowers": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Sevillana": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Seymour One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Shadows Into Light": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Shadows Into Light Two": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Shalimar": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Shantell Sans": {
				"category": "display",
				"variants": "300,400,500,600,700,800,300i,400i,500i,600i,700i,800i",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Shanti": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Share": {
				"category": "display",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Share Tech": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Share Tech Mono": {
				"category": "monospace",
				"variants": "400",
				"subsets": "ltr"
			},
			"Shippori Antique": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "japanese,ltr,ltr-ext"
			},
			"Shippori Antique B1": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "japanese,ltr,ltr-ext"
			},
			"Shippori Mincho": {
				"category": "serif",
				"variants": "400,500,600,700,800",
				"subsets": "japanese,ltr,ltr-ext"
			},
			"Shippori Mincho B1": {
				"category": "serif",
				"variants": "400,500,600,700,800",
				"subsets": "japanese,ltr,ltr-ext"
			},
			"Shojumaru": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Short Stack": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Shrikhand": {
				"category": "display",
				"variants": "400",
				"subsets": "gujarati,ltr,ltr-ext"
			},
			"Siemreap": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer"
			},
			"Sigmar One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Signika": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Signika Negative": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Silkscreen": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Simonetta": {
				"category": "display",
				"variants": "400,400i,900,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Single Day": {
				"category": "display",
				"variants": "400",
				"subsets": "korean"
			},
			"Sintony": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Sirin Stencil": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Six Caps": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Skranji": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Slabo 13px": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Slabo 27px": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Slackey": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Smokum": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Smooch": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Smooch Sans": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Smythe": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Sniglet": {
				"category": "display",
				"variants": "400,800",
				"subsets": "ltr,ltr-ext"
			},
			"Snippet": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Snowburst One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Sofadi One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Sofia": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Sofia Sans": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext"
			},
			"Sofia Sans Condensed": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext"
			},
			"Sofia Sans Extra Condensed": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext"
			},
			"Sofia Sans Semi Condensed": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext"
			},
			"Solitreo": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Solway": {
				"category": "serif",
				"variants": "300,400,500,700,800",
				"subsets": "ltr"
			},
			"Song Myung": {
				"category": "serif",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Sono": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Sonsie One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Sora": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext"
			},
			"Sorts Mill Goudy": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Source Code Pro": {
				"category": "monospace",
				"variants": "200,300,400,500,600,700,800,900,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Source Sans 3": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800,900,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Source Sans Pro": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,600,600i,700,700i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext,vietnamese"
			},
			"Source Serif 4": {
				"category": "serif",
				"variants": "200,300,400,500,600,700,800,900,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Source Serif Pro": {
				"category": "serif",
				"variants": "200,200i,300,300i,400,400i,600,600i,700,700i,900,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Space Grotesk": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Space Mono": {
				"category": "monospace",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Special Elite": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Spectral": {
				"category": "serif",
				"variants": "200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Spectral SC": {
				"category": "serif",
				"variants": "200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Spicy Rice": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Spinnaker": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Spirax": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Splash": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Spline Sans": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext"
			},
			"Spline Sans Mono": {
				"category": "monospace",
				"variants": "300,400,500,600,700,300i,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Squada One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Square Peg": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Sree Krushnadevaraya": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Sriracha": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Srisakdi": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Staatliches": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Stalemate": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Stalinist One": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Stardos Stencil": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Stick": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Stick No Bills": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,sinhala"
			},
			"Stint Ultra Condensed": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Stint Ultra Expanded": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Stoke": {
				"category": "serif",
				"variants": "300,400",
				"subsets": "ltr,ltr-ext"
			},
			"Strait": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Style Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Stylish": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Sue Ellen Francisco": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Suez One": {
				"category": "serif",
				"variants": "400",
				"subsets": "hebrew,ltr,ltr-ext"
			},
			"Sulphur Point": {
				"category": "sans-serif",
				"variants": "300,400,700",
				"subsets": "ltr,ltr-ext"
			},
			"Sumana": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Sunflower": {
				"category": "sans-serif",
				"variants": "300,500,700",
				"subsets": "korean,ltr"
			},
			"Sunshiney": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Supermercado One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Sura": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Suranna": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Suravaram": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Suwannaphum": {
				"category": "serif",
				"variants": "100,300,400,700,900",
				"subsets": "khmer,ltr"
			},
			"Swanky and Moo Moo": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Syncopate": {
				"category": "sans-serif",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Syne": {
				"category": "sans-serif",
				"variants": "400,500,600,700,800",
				"subsets": "greek,ltr,ltr-ext"
			},
			"Syne Mono": {
				"category": "monospace",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Syne Tactile": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Tai Heritage Pro": {
				"category": "serif",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,tai-viet,vietnamese"
			},
			"Tajawal": {
				"category": "sans-serif",
				"variants": "200,300,400,500,700,800,900",
				"subsets": "rtl,ltr"
			},
			"Tangerine": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Tapestry": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Taprom": {
				"category": "display",
				"variants": "400",
				"subsets": "khmer,ltr"
			},
			"Tauri": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Taviraj": {
				"category": "serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Teko": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Telex": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Tenali Ramakrishna": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Tenor Sans": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Text Me One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Texturina": {
				"category": "serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Thasadith": {
				"category": "sans-serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"The Girl Next Door": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"The Nautigal": {
				"category": "handwriting",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Tienne": {
				"category": "serif",
				"variants": "400,700,900",
				"subsets": "ltr"
			},
			"Tillana": {
				"category": "handwriting",
				"variants": "400,500,600,700,800",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Timmana": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,telugu"
			},
			"Tinos": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,hebrew,ltr,ltr-ext,vietnamese"
			},
			"Tiro Bangla": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "bengali,ltr,ltr-ext"
			},
			"Tiro Devanagari Hindi": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Tiro Devanagari Marathi": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Tiro Devanagari Sanskrit": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Tiro Gurmukhi": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "gurmukhi,ltr,ltr-ext"
			},
			"Tiro Kannada": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "kannada,ltr,ltr-ext"
			},
			"Tiro Tamil": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext,tamil"
			},
			"Tiro Telugu": {
				"category": "serif",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext,telugu"
			},
			"Titan One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Titillium Web": {
				"category": "sans-serif",
				"variants": "200,200i,300,300i,400,400i,600,600i,700,700i,900",
				"subsets": "ltr,ltr-ext"
			},
			"Tomorrow": {
				"category": "sans-serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext"
			},
			"Tourney": {
				"category": "display",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Trade Winds": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Train One": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Trirong": {
				"category": "serif",
				"variants": "100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i",
				"subsets": "ltr,ltr-ext,thai,vietnamese"
			},
			"Trispace": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Trocchi": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Trochut": {
				"category": "display",
				"variants": "400,400i,700",
				"subsets": "ltr"
			},
			"Truculenta": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Trykker": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Tulpen One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Turret Road": {
				"category": "display",
				"variants": "200,300,400,500,700,800",
				"subsets": "ltr,ltr-ext"
			},
			"Twinkle Star": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Ubuntu": {
				"category": "sans-serif",
				"variants": "300,300i,400,400i,500,500i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext"
			},
			"Ubuntu Condensed": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext"
			},
			"Ubuntu Mono": {
				"category": "monospace",
				"variants": "400,400i,700,700i",
				"subsets": "cyrillic,cyrillic-ext,greek,greek-ext,ltr,ltr-ext"
			},
			"Uchen": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr,tibetan"
			},
			"Ultra": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Unbounded": {
				"category": "display",
				"variants": "200,300,400,500,600,700,800,900",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Uncial Antiqua": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Underdog": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,ltr,ltr-ext"
			},
			"Unica One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"UnifrakturCook": {
				"category": "display",
				"variants": "700",
				"subsets": "ltr"
			},
			"UnifrakturMaguntia": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Unkempt": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr"
			},
			"Unlock": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Unna": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Updock": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Urbanist": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext"
			},
			"VT323": {
				"category": "monospace",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Vampiro One": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Varela": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Varela Round": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "hebrew,ltr,ltr-ext,vietnamese"
			},
			"Varta": {
				"category": "sans-serif",
				"variants": "300,400,500,600,700",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Vast Shadow": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Vazirmatn": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900",
				"subsets": "rtl,ltr,ltr-ext"
			},
			"Vesper Libre": {
				"category": "serif",
				"variants": "400,500,700,900",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Viaoda Libre": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Vibes": {
				"category": "display",
				"variants": "400",
				"subsets": "rtl,ltr"
			},
			"Vibur": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Vidaloka": {
				"category": "serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Viga": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Voces": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Volkhov": {
				"category": "serif",
				"variants": "400,400i,700,700i",
				"subsets": "ltr"
			},
			"Vollkorn": {
				"category": "serif",
				"variants": "400,500,600,700,800,900,400i,500i,600i,700i,800i,900i",
				"subsets": "cyrillic,cyrillic-ext,greek,ltr,ltr-ext,vietnamese"
			},
			"Vollkorn SC": {
				"category": "serif",
				"variants": "400,600,700,900",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Voltaire": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Vujahday Script": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Waiting for the Sunrise": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Wallpoet": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr"
			},
			"Walter Turncoat": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Warnes": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Water Brush": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Waterfall": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Wellfleet": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Wendy One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Whisper": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"WindSong": {
				"category": "handwriting",
				"variants": "400,500",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Wire One": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "ltr"
			},
			"Work Sans": {
				"category": "sans-serif",
				"variants": "100,200,300,400,500,600,700,800,900,100i,200i,300i,400i,500i,600i,700i,800i,900i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Xanh Mono": {
				"category": "monospace",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Yaldevi": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700",
				"subsets": "ltr,ltr-ext,sinhala"
			},
			"Yanone Kaffeesatz": {
				"category": "sans-serif",
				"variants": "200,300,400,500,600,700",
				"subsets": "cyrillic,ltr,ltr-ext,vietnamese"
			},
			"Yantramanav": {
				"category": "sans-serif",
				"variants": "100,300,400,500,700,900",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Yatra One": {
				"category": "display",
				"variants": "400",
				"subsets": "devanagari,ltr,ltr-ext"
			},
			"Yellowtail": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Yeon Sung": {
				"category": "display",
				"variants": "400",
				"subsets": "korean,ltr"
			},
			"Yeseva One": {
				"category": "display",
				"variants": "400",
				"subsets": "cyrillic,cyrillic-ext,ltr,ltr-ext,vietnamese"
			},
			"Yesteryear": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Yomogi": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext,vietnamese"
			},
			"Yrsa": {
				"category": "serif",
				"variants": "300,400,500,600,700,300i,400i,500i,600i,700i",
				"subsets": "ltr,ltr-ext,vietnamese"
			},
			"Yuji Boku": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Yuji Mai": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Yuji Syuku": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Yusei Magic": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "japanese,ltr,ltr-ext"
			},
			"ZCOOL KuaiLe": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "chinese-simplified,ltr"
			},
			"ZCOOL QingKe HuangYou": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "chinese-simplified,ltr"
			},
			"ZCOOL XiaoWei": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "chinese-simplified,ltr"
			},
			"Zen Antique": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,greek,japanese,ltr,ltr-ext"
			},
			"Zen Antique Soft": {
				"category": "serif",
				"variants": "400",
				"subsets": "cyrillic,greek,japanese,ltr,ltr-ext"
			},
			"Zen Dots": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Zen Kaku Gothic Antique": {
				"category": "sans-serif",
				"variants": "300,400,500,700,900",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Zen Kaku Gothic New": {
				"category": "sans-serif",
				"variants": "300,400,500,700,900",
				"subsets": "cyrillic,japanese,ltr,ltr-ext"
			},
			"Zen Kurenaido": {
				"category": "sans-serif",
				"variants": "400",
				"subsets": "cyrillic,greek,japanese,ltr,ltr-ext"
			},
			"Zen Loop": {
				"category": "display",
				"variants": "400,400i",
				"subsets": "ltr,ltr-ext"
			},
			"Zen Maru Gothic": {
				"category": "sans-serif",
				"variants": "300,400,500,700,900",
				"subsets": "cyrillic,greek,japanese,ltr,ltr-ext"
			},
			"Zen Old Mincho": {
				"category": "serif",
				"variants": "400,500,600,700,900",
				"subsets": "cyrillic,greek,japanese,ltr,ltr-ext"
			},
			"Zen Tokyo Zoo": {
				"category": "display",
				"variants": "400",
				"subsets": "ltr,ltr-ext"
			},
			"Zeyada": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "ltr"
			},
			"Zhi Mang Xing": {
				"category": "handwriting",
				"variants": "400",
				"subsets": "chinese-simplified,ltr"
			},
			"Zilla Slab": {
				"category": "serif",
				"variants": "300,300i,400,400i,500,500i,600,600i,700,700i",
				"subsets": "ltr,ltr-ext"
			},
			"Zilla Slab Highlight": {
				"category": "display",
				"variants": "400,700",
				"subsets": "ltr,ltr-ext"
			}
		};

		var dictionaries = {
			'en': {
				'selectFont': 'Select a font',
				'search': 'Search',
				'allLangs': 'All languages',
				'favFonts': 'Favorite fonts',
				'localFonts': 'Local fonts',
				'googleFonts': 'Google fonts',
				'select': 'Select',
				'styles': 'styles',
				'sampleText': 'The quick brown fox jumps over the lazy dog.',
				'sampleTextEditable': 'Sample text, editable'
			},
			'nl': {
				'selectFont': 'Kies een lettertype',
				'search': 'Zoek',
				'allLangs': 'Alle talen',
				'favFonts': 'Favoriete lettertypen',
				'localFonts': 'Lokale lettertypen',
				'googleFonts': 'Google lettertypen',
				'select': 'Kies',
				'styles': 'stijlen',
				'sampleText': 'Wazig tv-filmpje rond chique skybox.',
				'sampleTextEditable': 'Voorbeeldtekst, bewerkbaar'
			},
			'de': {
				'selectFont': 'Schriftart wählen',
				'search': 'Suchen',
				'allLangs': 'Alle Sprachen',
				'favFonts': 'Favorisierte Schriftarten',
				'localFonts': 'Lokale Schriftarten',
				'googleFonts': 'Google Schriftarten',
				'select': 'Wählen',
				'styles': 'stile',
				'sampleText': 'Vogel Quax zwickt Johnys Pferd Bim.',
				'sampleTextEditable': 'Beispieltext, editierbar'
			},
			'es': {
				'selectFont': 'Seleccionar fuente',
				'search': 'Buscar',
				'allLangs': 'Todos los idiomas',
				'favFonts': 'Fuentes favoritas',
				'localFonts': 'Fuentes locales',
				'googleFonts': 'Fuentes de Google',
				'select': 'Seleccionar',
				'styles': 'estilos',
				'sampleText': 'La cigüeña tocaba cada vez mejor el saxofón y el búho pedía kiwi y queso',
				'sampleTextEditable': 'Texto de ejemplo, editable'
			},
			'fr': {
				'selectFont': 'Selectionner une police',
				'search': 'Rechercher',
				'allLangs': 'Toutes les langues',
				'favFonts': 'Polices favorites',
				'localFonts': 'Polices locales',
				'googleFonts': 'Polices Google',
				'select': 'Selectionner',
				'styles': 'Styles',
				'sampleText': 'Le vif renard brun saute par-dessus le chien paresseux.',
				'sampleTextEditable': 'Texte d\'exemple, éditable'
			}
		};

		var settings = {
			lang: 'en', // Interface language
			variants: true, // Whether or not to show font variants
			nrRecents: 3, // How many recently picked fonts to remember (shown in 'Favorite fonts' section)
			lazyLoad: true, // Whether or not to lazy load fonts
			debug: false, // Debugging shows some useful info in console
			localFontsUrl: '/fonts/', // Where .woff/.ttf files (for local fonts) reside
			localFontsType: 'woff', // Either 'ttf', 'woff', 'woff2' or 'otf'
			parentElement: 'body', // What element to attach the Fontpicker to

			localFonts: {// Default: web safe fonts available on all platforms
				"Arial": {
					"category": "sans-serif",
					"variants": "400,400i,600,600i"
				},
				"Courier New": {
					"category": "monospace",
					"variants": "400,400i,600,600i"
				},
				"Georgia": {
					"category": "serif",
					"variants": "400,400i,600,600i"
				},
				"Tahoma": {
					"category": "sans-serif",
					"variants": "400,400i,600,600i"
				},
				"Times New Roman": {
					"category": "serif",
					"variants": "400,400i,600,600i"
				},
				"Trebuchet MS": {
					"category": "sans-serif",
					"variants": "400,400i,600,600i"
				},
				"Verdana": {
					"category": "sans-serif",
					"variants": "400,400i,600,600i",
				}
			}
		}; // End settings

		var Fontpicker = (function() {

			function Fontpicker(original, options) {
				if (options.googleFonts && Array.isArray(options.googleFonts)) {
					// User supplied an array of Google fonts.
					var googleFonts = {}, fontFamily;
					for (var f = 0; f < options.googleFonts.length; f++) {
						fontFamily = options.googleFonts[f];
						googleFonts[fontFamily] = __googleFonts[fontFamily];
					}
					options.googleFonts = googleFonts;
				}
				else if (false !== options.googleFonts) {
					// If user did not supply a subset of Google Fonts, list them all
					options.googleFonts = __googleFonts;
				}

				if (!options.localFonts) {
					options.localFonts = [];
				}

				if (!dictionaries[options.lang]) {
					options.lang = 'en';
				}

				this.dictionary = dictionaries[options.lang];

				this.allFonts = {'google':options.googleFonts, 'local':options.localFonts};
				this.options = options;
				this.$original = $(original);
				this.setupHtml();
				this.bindEvents();
			}

			Fontpicker.prototype = {

				/**
				 * Load font, either from Google or from local url.
				 *
				 * @param {string} type Font type, either 'google' or 'local'.
				 * @param {string} font Font family name. F.e: 'Chakra', 'Zilla Slab'.
				 */
				loadFont: function(type, font) {
					if (fontsLoaded[font]) { return; }
					fontsLoaded[font] = true;

					switch(type) {
						case 'google':
							this.options.debug && console.log('Loading Google font ' + font + ' from ' + url);
							var url = 'https://fonts.googleapis.com/css?family=' + font.replace(/ /g,'+') + ':' + this.options.googleFonts[font].variants + '&display=swap';
							$('head').append($('<link>', {href:url, rel:'stylesheet', type:'text/css'}));
							break;

						case 'local':
							this.options.debug && console.log('Loading local font ' + font);
							if ('FontFace' in window) {
								new FontFace(font, "url('" + this.options.localFontsUrl + font + "." + this.options.localFontsType +"')").load().then(function(font) {
									document.fonts.add(font);
								});
							}
							else {
								var map = {ttf:'truetype', woff:'woff', woff2:'woff2', otf:'opentype'};
								$('head').append("<style> @font-face { font-family:'" + font + "'; src:local('" + font + "'), url('" + this.options.localFontsUrl + font + "." + this.options.localFontType + "') format('" + map[this.options.localFontType] + "'); } </style>");
							}
							break;
					}
				},

				/**
				 * Show an (editable) font sample.
				 *
				 * @param {object} $li jQuery list object to extract font spec from (stored in data attributes).
				 */
				showSample: function($li) {
					$('.vb-fp-sample', this.$element).css({
						fontFamily: "'" + $li.data('font-family') + "'",
						fontStyle: $li.data('font-italic') ? 'italic' : 'normal',
						fontWeight: $li.data('font-weight') || 400
					});
				},

				/**
				 * Handle key presses.
				 *
				 * @param {object} e Event.
				 * @param {object} el Element that received the event.
				 */
				keyDown: function(e, el) {
					function stop(e) {
						e.preventDefault();
						e.stopPropagation();
					}

					var $activeLi = $('li.vb-fp-active:visible', this.$results);

					if ((e.keyCode >= 49 && e.keyCode <= 57) || (e.keyCode >= 97 && e.keyCode <= 105)) {
						// Numbers 1-9
						stop(e);
						var fw = 100 * (e.keyCode - (e.keyCode >= 97 ? 96 : 48));
						$('.vb-fp-pill[data-font-weight='+fw+']', $activeLi).trigger('click');
						return;
					}

					switch(e.keyCode) {
						case 73: // i, italic
							stop(e);
							$('.vb-fp-pill.italic:visible', $activeLi).trigger('click');
							break;

						case 38: // Cursor up
							stop(e);
							$prevLi = $activeLi.prevAll(':not(.vb-fp-divider):visible:first');
							if ($prevLi.length == 0) {
								$prevLi = $('li:not(.vb-fp-divider):visible:last', this.$results);
							}
							$prevLi.trigger('mouseenter').trigger('click');

							__scrollIntoViewIfNeeded($prevLi[0]);
							break;

						case 40: // Cursor down
							stop(e);
							$nextLi = $activeLi.nextAll(':not(.vb-fp-divider):visible:first');
							if ($nextLi.length == 0) {
								$nextLi = $('li:not(.vb-fp-divider):visible:first', this.$results);
							}
							$nextLi.trigger('mouseenter').trigger('click');

							__scrollIntoViewIfNeeded($nextLi[0]);
							break;

						case 13: // Enter
							stop(e);
							$('li.vb-fp-active', this.$results).find('button.apply').trigger('click');
 
							break;

						case 27: // Esc
							stop(e);
							$('.vb-fp-close', this.$modal).trigger('click');
							break;
					}
				},

				/**
				 * Handle mouse enter events on items in the font list.
				 *
				 * @param {object} e Event.
				 * @param {object} el Element that received the event.
				 */
				mouseEnter: function(e, el) {
					var $li = $(el);
					$('li.vb-fp-hover', this.$results).removeClass('vb-fp-hover');
					$li.addClass('vb-fp-hover');

					this.loadFont($li.data('font-type'), $li.data('font-family'));
					this.showSample($li);
				},

				/**
				 * Handle clicks on items in the font list.
				 * @param {object} e Event.
				 * @param {object} el Element that received the event.
				 */
				click: function(e, el) {
					var $li = $(el), self = this,
						fontType = $li.data('font-type'),
						fontFamily = $li.data('font-family'),
						italic = $li.data('font-italic') || false,
						weight = $li.data('font-weight') || 400,
						$lis = $("li[data-font-family='" + fontFamily + "']", this.$results),
						favorites = __cookie('favs'),
						favoriteFonts = favorites ? favorites.split(',') : [];
 
					$('li.vb-fp-active', this.$results).removeClass('vb-fp-active').find('.vb-fp-variants,.vb-fp-btns').remove();

					$li.addClass('vb-fp-active');

					var $btns = $('<div class="vb-fp-btns">'),
						isFav = favoriteFonts.indexOf(fontType + ':' + fontFamily) != -1;

					$btns.append(
						$('<span class="vb-fp-favorite' + (isFav ? ' checked' : '') + '"></span>')
						.on('click', function(e) {
							e.stopPropagation();

							var idx = favoriteFonts.indexOf(fontType + ':' + fontFamily);
							if ($(this).is('.checked')) {
								// Remove from favorites
								if (idx != -1) {
									favoriteFonts.splice(idx, 1);
								}
							}
							else {
								// Add to favorites
								if (-1 == idx) {
									favoriteFonts.push(fontType + ':' + fontFamily);
								}
							}
							$(this).toggleClass('checked');
							__cookie('favs', favoriteFonts.join(','));
						}),

						$('<button type="button" class="vb-fp-btn apply">')
						.html(this.dictionary['select'])
						.on('click', function(e) {
							e.stopPropagation();

							italic = $li.data('font-italic');
							weight = $li.data('font-weight') || 400;

							var value = fontFamily;
							if (self.options.variants) {
								value += ':' + weight + (italic ? 'i':'');
							}

							self.$select.css({
								fontFamily: "'" + fontFamily  + "'",
								fontStyle: italic ? 'italic' : 'normal',
								fontWeight: weight,
								'--vb-remove-display': 'inline-block',
							}).find('.vb-fp-fontspec').html(value);

							self.$original.val(value).change(); // Update original <input> element

							// Call onSelect callback, if specified
							if (!!self.options.onSelect) {
								self.options.onSelect({
									fontType: fontType,
									fontFamily: fontFamily,
									fontStyle: italic ? 'italic' : 'normal',
									fontWeight: weight,
									fontSpec: value
								});
							}

							self.toggleModal('hide');

							// Save recent
							if (!!self.options.nrRecents) {
								var recentFonts = __cookie('recents'),
									cookieVal = $li.data('font-type') + ':' + fontFamily;

								recentFonts = recentFonts ? recentFonts.split(',') : [];
								if (recentFonts.indexOf(cookieVal) == -1) {
									recentFonts.unshift(cookieVal);
								}

								recentFonts = recentFonts.slice(0,self.options.nrRecents); // Remember last X
								__cookie('recents', recentFonts.join(','));
							}
						})
					)
					$btns.appendTo($li);

					var font = this.allFonts[fontType][fontFamily],
						variants = font.variants ? font.variants.split(',') : [];

					if (this.options.variants && variants.length > 1) {
						var $variants = $('<div class="vb-fp-variants">'),
							hasItalic = false;

						for (var v = 0; v < variants.length; v++) {
							if (/i$/.test(variants[v])) {
								if (!hasItalic) { hasItalic = true; }
								continue;
							}

							let variant = variants[v],
								fontWeight = +variant.replace(/i$/,'');

							v > 0 && $variants.append(' '); // Separate by space

							$('<span data-font-weight="' + fontWeight + '" class="vb-fp-pill weight' + (weight == fontWeight ? ' checked' : '') + '">')
							.text(variant)
							.on('click', function(e) {
								e.stopPropagation();

								if (variants.indexOf(fontWeight+'i') == -1) {
									// This font weight does not have an italic variant
									$('.vb-fp-pill.italic', $li).removeClass('checked').css('display', 'none');
									italic = false;
									$li.data('font-italic', italic);
								}
								else {
									// This font weight does have an italic variant
									$('.vb-fp-pill.italic', $li).css('display', '');
								}

								$('span.vb-fp-pill.weight', $li).removeClass('checked');
								$(this).addClass('checked');

								$lis.data('font-weight', fontWeight); // Set for favorite and normal

								self.showSample($li);
							})
							.appendTo($variants);
						}

						if (hasItalic) {
							$variants.append(' ');
							$('<span class="vb-fp-pill italic ' + (italic ? ' checked' : '') + '">')
							.css('display', variants.indexOf(weight+'i') == -1 ? 'none' : '')
							.html('italic')
							.on('click', function(e) {
								e.stopPropagation();
								italic = !italic;
								$(this).toggleClass('checked');

								$lis.data('font-italic', italic); // Set for favorite and normal

								self.showSample($li);
							}).appendTo($variants);
						}

						$li.append($variants);
					}

					else if (variants.length == 1 && /i$/.test(variants[0])) {
						$lis.data('font-italic', true);
					}
				},

				/**
				 * Turn a font spec (Arial:700i, Canga:400) into its components: family, weight and italic.
				 *
				 * @param {string} fontSpec The font specification to split into components.
				 * @return {object} An object containing 3 items: family (string), weight (int) and italic (bool).
				 */
				fontSpecToComponents: function(fontSpec) {
					var tmp = fontSpec.split(':'),
						family = tmp[0],
						variant = tmp[1] || '400',
						italic = false, weight = 400;

					if (/(\d+)i$/.test(variant)) {
						italic = true;
						weight = +RegExp.$1;
					}
					else {
						weight = +variant;
					}

					return {
						family: family,
						weight: weight,
						italic: italic
					}
				},

				/**
				 * Style the original input element with a font.
				 *
				 * @param {string} fontSpec The font specification, f.e: 'Changa:400i' or 'Arial'.
				 */
				applyFontToOriginalInput: function(fontSpec) {
					if ('' === fontSpec) {
						this.$select
						.removeAttr('style')
						.find('.vb-fp-fontspec')
						.html(this.dictionary['selectFont']);

						this.$original.val('');
						return;
					}

					var font = this.fontSpecToComponents(fontSpec);
					this.loadFont(this.options.googleFonts !== false && __googleFonts[font.family] ? 'google' : 'local', font.family);

					this.$select.css({
						fontFamily: "'" + font.family + "'",
						fontStyle: font.italic ? 'italic' : 'normal',
						fontWeight: font.weight,
								'--vb-remove-display': 'inline-block',
					})
					.find('.vb-fp-fontspec').html(fontSpec);
				},

				/**
				 * Bind all events.
				 */
				bindEvents: function() {
					var self = this;

					this.$results
					.on('keydown', function(e) {
						self.keyDown(e, this);
					})
					.on('mouseenter', 'li:not(.vb-fp-divider):visible', function(e) {
						self.mouseEnter(e, this);
					})
					.on('click', 'li:not(.vb-fp-divider):visible', function(e) {
						self.click(e, this);
					})
					.on('dblclick', 'li:not(.vb-fp-divider):visible', function(e) {
						$('li.vb-fp-active', this.$results).find('button.apply').trigger('click');
 					});

					this.$original.on('change', function(e) {
						self.applyFontToOriginalInput(this.value);
					});
				},

				/**
				 * Automatically load fonts as they come in to view.
				 */
				lazyLoad: function() {
					if (!window.IntersectionObserver) { return; }

					var self = this, $li;

					var observer = new IntersectionObserver(function(lis) {
						[].forEach.call(lis, function(li) {
							if (li.intersectionRatio > 0) {
								observer.unobserve(li.target); // Load only once per li
								$li = $(li.target);
								self.loadFont($li.data('font-type'), $li.data('font-family'));
								$li.css('fontFamily', "'" + $li.data('font-family') + "'");
							}
						});
					});

					$('li:not(.vb-fp-divider)', this.$results).each(function() {
						observer.observe(this);
					});
				},

				/**
				 * Show or hide the fontpicker modal window.
				 *
				 * @param {string} state Either 'hide' or 'show'. When omitted visibility of the modal is toggled.
				 */
				toggleModal: function(state) {
					var slef=this;
					if (!state) {
						state = this.$modal.is(':visible') ? 'hide' : 'show';
					}

					if ('hide' == state) {
						// Hide modal
 						$('.vb-fp-fav,.vb-fp-variants,.vb-fp-btns').remove();

						this.$modal.css('display','none');
						$('.vb-fp-modal-backdrop', this.$element).remove();
						$(this.options.parentElement).removeClass('vb-fp-modal-open');
						$('span', this.$select).focus();
  							var $data_id =this.$original.attr('name');
//setTimeout(function() {	
  						  
					}
					else {
						$(this.options.parentElement).append(this.$element);

						// Show modal
						$(this.options.parentElement).addClass('vb-fp-modal-open');

						this.$element.append(
							$('<div class="vb-fp-modal-backdrop">')
							.on('click', function() {
								// Click outside modal window closes the modal
								$('.vb-fp-close', this.$modal).trigger('click');
							})
						);

						this.$modal.css('display','flex');

						this.getFavorites(); // List favorites & recents

						var fontSpec = this.$original.val();
						if (fontSpec) {
							var font = this.fontSpecToComponents(fontSpec),
								$li = $("li[data-font-family='" + font.family + "']", this.$results); // Either 0, 1 or 2 elements

							if ($li.length > 0) {
								$li.data({
									'font-italic': font.italic,
									'font-weight': font.weight
								}).eq(0).trigger('click');

								__scrollIntoViewIfNeeded($li[0]);
							}
						}
						else {
							this.$results.scrollTop(0);
						}

						this.options.lazyLoad && this.lazyLoad();
						this.$results.focus(); // Make keyboard work
					}
				},

				/**
				 * Apply user filters to font list: language, categories and search term.
				 */
				applyFilter: function() {
					var lang = this.$lang.val(),
						searchTerm = this.$search.val().trim(),
						cats = [];
					 
					$('.vb-fp-category').each(function() {
 							cats.push($(this).data('category'));
 					}); 

					// Remember lang and cats
					__cookie('lang', '' === lang ? false : lang);
					__cookie('cats', cats.join(','));

					for (var c in this.allFonts) {
						for (var f in this.allFonts[c]) {
							var item = this.allFonts[c][f],
								langs = item.subsets ? item.subsets.split(',') : [],
								$li = $("li[data-font-family='" + f + "']", this.$results),
								cat = item.category || 'other';

						 
								$li.show();
							 
						}
					}
				},

				/**
				 * Construct filter UI.
				 */
				getFilterUI: function() {
					var self = this,
						$searchWrap = $('<div class="vb-fp-search-wrap vb_title_search vb_icn_search">');

					this.$filter = $('<div class="vb-fp-filter">');

					// Search input
					this.$search = $('<input>', {'class':'vb-fp-search search-icon-control  ', type:'text', placeholder:this.dictionary['search'], spellcheck:false})
					.on('keyup', function() {
						self.applyFilter();
					})
					.appendTo($searchWrap);

					// Clear button
					$('<div class="vb-fp-clear">')
					.on('click', function() {
						self.$search.val('').focus();
						self.applyFilter();
					})
					.appendTo($searchWrap);

					// Language pulldown
					var opts = ['<option value="">' + this.dictionary['allLangs'] + '</option>'];
					for (var l in googleFontLangs) {
						opts.push('<option value="' + l + '">' + googleFontLangs[l] + '</option>');
					}
					this.$lang = $('<select class="vb-fp-lang">').on('change', function() {
						self.applyFilter();
					}).html(opts.join(''));

					this.$filter.append(
						$('<div class="vb-fp-row">').append(
							$searchWrap,
							this.$lang
						)
					);

					$('<div class="hr">').appendTo(this.$filter);

					var gFontCats = googleFontCats.slice(0); // Clone
					gFontCats.push('other');
					for (var g = 0; g < gFontCats.length; g++) {
						$('<span class="vb-fp-category vb-fp-pill checked">')
						.data('category', gFontCats[g])
						.text(gFontCats[g])
						.on('click', function() {
							$(this).toggleClass('checked');
							self.applyFilter();
						})
						.appendTo(this.$filter);
					}
				},

				/**
				 * Construct font list.
				 */
				getFontsList: function() {
					var self = this,
						$frag = $(document.createDocumentFragment()), // Use a document fragment to increase performance
						$li,
						fontFamily;

					function append(fontType, fontFamily) {
						var font = self.allFonts[fontType][fontFamily], small = '';
						if (!font) { return; } // Continue if font does not exist

						if (font.category || font.variants) {
							var items = [];
							if (font.category) { items.push(font.category); }
							if (self.options.variants && font.variants) {
								var nr = font.variants.split(',').length;
								if (nr > 1) {
									items.push(nr + ' ' + self.dictionary['styles']);
								}
							}
							small = ' <small>' + items.join(', ') + '</small>';
						}

						$li = $('<li>', {'data-font-type':fontType, 'data-font-family':fontFamily})
						.html(fontFamily + small);

						$frag.append($li[0]);
					}

					// Local fonts
					if (objLength(this.options.localFonts) > 0) {
						$li = $('<li class="vb-fp-divider">' + this.dictionary['localFonts'] + '</li>');
						$frag.append($li[0]);
						for (fontFamily in this.options.localFonts) {
							append('local', fontFamily);
						}
					}

					// Google fonts
					if (objLength(this.options.googleFonts) > 0) {
						$li = $('<li class="vb-fp-divider">' + this.dictionary['googleFonts'] + '</li>');
						$frag.append($li[0]);
						for (fontFamily in this.options.googleFonts) {
							append('google', fontFamily);
						}
					}

					this.$results = $('<ul>', {'class':'vb-fp-results', tabindex:0}).append($frag);
										//		 $('.vb_options .vb_control').trigger('input');

				},

				/**
				 * Construct list of favorited and recently picked fonts
				 */
				getFavorites: function() {
					var favoriteFonts = __cookie('favs'),
						recentFonts = __cookie('recents');

					favoriteFonts = favoriteFonts ? favoriteFonts.split(',') : [];
					recentFonts = (!!this.options.nrRecents && recentFonts) ? recentFonts.split(',') : [];

					// Dedupe:
					var fonts = recentFonts.slice(0);
					for (var f = 0; f < favoriteFonts.length; f++) {
						if (fonts.indexOf(favoriteFonts[f]) == -1) {
							fonts.push(favoriteFonts[f]);
						}
					}

					var $frag = $(document.createDocumentFragment()), $li = null, $orgLi, tmp, fontType, fontFamily, font;

					for (var f = 0; f < fonts.length; f++) {
						tmp = fonts[f].split(':'), fontType = tmp[0], fontFamily = tmp[1], font = this.allFonts[fontType][fontFamily];
						if (!font) { continue; }

						$orgLi = $("[data-font-family='" + fontFamily + "']", this.$results);
						if ($orgLi.length > 0) {
							$li = $orgLi.clone().addClass('vb-fp-fav');
							$frag.append($li[0]);
						}
					}

					if (null !== $li) {
						$frag.prepend($('<li class="vb-fp-fav vb-fp-divider">' + this.dictionary['favFonts'] + '</li>')[0]);
						this.$results.prepend($frag);
					}
				},

				/**
				 * Setup HTML structure for the font picker.
				 */
				setupHtml: function() {
					var self = this,
						fontSpec = this.$original.val();

					this.$original.hide();
					this.$original.attr('name');

					 
 
					this.$element = $('<div>', {'class': 'vb-font-picker'});

					this.$modal = $('<div class="vb-fp-modal">').appendTo(this.$element);
					
					
					this.$modal.append(
						$('<div class="vb-fp-header vb_options_title">').append(
							$('<div class="vb-fp-icons">').append(
								$('<span class="vb-fp-close vb_icn_close"></span>').on('click', function() {
									self.toggleModal('hide');
								})
							),
							$('<h3>').text(this.dictionary['selectFont'])
						)
					);

					this.getFilterUI();
					this.$modal.append(this.$filter);

					this.$sample = $('<div>', {'class':'vb-fp-sample', contenteditable:true, spellcheck:false, title:this.dictionary['sampleTextEditable']})
						.html(this.dictionary['sampleText'])
						.appendTo(this.$modal);

					this.getFontsList();
					this.$modal.append(this.$results);

					var lang = __cookie('lang'), cats = __cookie('cats');

					if (lang) {
						this.$lang.val(lang);
					}

					if (cats) {
						cats = cats.split(',');
						$('.vb-fp-category', this.$filter).each(function() {
							if (-1 == cats.indexOf($(this).data('category'))) {
								$(this).removeClass('checked');
							}
							else {
								$(this).addClass('checked');
							}
						});
					}

					if (lang || cats) {
						self.applyFilter();
					}

					 
					this.$select =
						$('<div class="vb-font-picker vb-fp-select">')
						.on('click', function() {
							$(self.options.parentElement).append(self.$element);

							self.toggleModal('show');
						})
						.on('keydown', function(e) {
							// Open the modal with spacebar
							if (e.keyCode == 32) {
								e.stopPropagation();
								e.preventDefault();
								self.toggleModal('show');
							}
						})
						.append('<span class="vb-fp-fontspec" tabindex="0">' + (fontSpec ? fontSpec : this.dictionary['selectFont']) + '</span>');


					if (!!self.options.showClear) {
						// Add a clear button
						self.$select
						.append($('<span class="vb-fp-clear"></span>')
						.on('click', function(e) {
							e.stopPropagation();

							self.$select
							.removeAttr('style')
							.find('.vb-fp-fontspec')
							.html(self.dictionary['selectFont']);;

							self.$original.val('').change(); // Update original <input> element
						}));
					}

					this.$original.after(this.$select);
					
					fontSpec && self.applyFontToOriginalInput(fontSpec);
	
				},

				//
				// Public Methods, via $element.fontpicker(method)
				//

				/**
				 * Show the fontpicker.
				 */
				show: function() {
					var el = $(this).data('plugin_' + pluginName);
					if (!el.$select) {
						throw new Error('jquery.'+pluginName+': Cannot show, as I\'ve been destroyed.');
					}
					el.toggleModal('show');
				},

				/**
				 * Hide the fontpicker.
				 */
				hide: function() {
					var el = $(this).data('plugin_' + pluginName);
					if (!el.$select) {
						throw new Error('jquery.'+pluginName+': Cannot hide, as I\'ve been destroyed.');
					}
					el.toggleModal('hide');
				},

				/**
				 * Destroy the fontpicker plugin, revert element back to original.
				 */
				destroy: function() {
					var el = $(this).data('plugin_' + pluginName);
					if (!el.$select) {
						throw new Error('jquery.'+pluginName+': Cannot destroy, as I\'ve been destroyed already.');
					}
					el.toggleModal('hide');
					el.$select.remove();
					el.$element.remove();
					el.$original.off('setFont');
					el.$original.show();
					el.$select = el.$element = el.$original = el.$modal = null;
					$(el).removeData('plugin_' + pluginName);
				}
			}; // End prototype

			return Fontpicker;
		})();

		if (typeof arguments[0] === 'string') {
			var methodName = arguments[0],
				args = Array.prototype.slice.call(arguments, 1),
				returnVal;

			this.each(function() {
				if ($.data(this, 'plugin_' + pluginName) && typeof $.data(this, 'plugin_' + pluginName)[methodName] === 'function') {
					returnVal = $.data(this, 'plugin_' + pluginName)[methodName].apply(this, args);
				}
				else {
					throw new Error('jquery.'+pluginName+': Method ' +  methodName + ' does not exist.');
				}
			});

			return returnVal !== undefined ? returnVal : this; // Preserve chainablility
		}

		return this.each(function() {
			if (!$.data(this, 'plugin_'+pluginName)) {
				// If options exist, merge them
				options && $.extend(settings, options);
				$.data(this, 'plugin_'+pluginName, new Fontpicker(this, settings));
			}
		});
	};
})(jQuery);
