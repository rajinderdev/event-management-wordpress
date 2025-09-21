(function ($) {
    $.vb_rtl_number = function (input) {
		if ($('body').hasClass('rtl')) {
        var english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        var persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

        function convert(str) {
            if (typeof str !== 'string') str = String(str);
            for (var i = 0; i < 10; i++) {
                str = str.replace(new RegExp(english[i], 'g'), persian[i]);
            }
            return str;
        }

        if (input == null) return input;

        if (typeof input === 'number' || typeof input === 'string') {
            return convert(input);
        }

        if (Array.isArray(input) || input instanceof NodeList || input instanceof HTMLCollection) {
            Array.from(input).forEach(function (el) {
                $.vb_rtl_number(el);
            });
            return;
        }

        if (input instanceof jQuery) {
            input.each(function () {
                $.vb_rtl_number(this);
            });
            return;
        }

        if (input.nodeType === 1) {
            var tag = input.tagName.toLowerCase();

            if (tag === 'input' || tag === 'textarea') {
                input.value = convert(input.value);
            } else if (tag === 'select') {
                Array.from(input.options).forEach(function (opt) {
                    opt.text = convert(opt.text);
                });
            } else {
                input.innerHTML = convert(input.innerHTML);
            }
            return;
        }

        if (typeof input === 'object' && input.constructor) {
            try {
                return convert(input.toString());
            } catch (e) {
                return input;
            }
        }
		}
        return input;
    };
})(jQuery);
