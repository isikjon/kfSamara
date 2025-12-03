'use strict';

// keys
var apiKey = 'a6f29cf6-4d53-4bb9-b188-3f8f1efee4f8';

// refs

var measureTypeName = ['шт','кг','г','л','мл'];

var commonStatus = {
	IN_ACTIVE	: 0,
	ACTIVE		: 1
};
var transactionPaymentType = {
	ONLINE		: 0,
	OFFLINE		: 1
};
var orderPaymentType = {
	CARD		: 0,
	CASH		: 1
};
var orderPickup = {
	DELIVERY	: 0,
	PICKUP		: 1
};
var orderPaid = {
	NOT_PAID	: 0,
	PAID		: 1
}
var orderType = {
	CLIENT		: 0,
	DISPATCHER	: 1,
	OPERATOR	: 2
};
var targetType = {
	DISPATCHER	: 0,
	OPERATOR	: 1,
	WEBSITE		: 2,
	IOS			: 3,
	ANDROID		: 4,
	VK			: 5,
	ROBOT		: 6
};
var orderStatus = {
	USER_ADDED			: 0,
	USER_PAID			: 1,
	OPERATOR_WAIT		: 2,
	COOK_WAIT			: 3,
	COOK_ACCEPTED		: 4,
	COOK_DONE			: 5,
	COLLECTOR_WAIT		: 6,
	COLLECTOR_ACCEPTED	: 7,
	COLLECTOR_DONE		: 8,
	LOGIST_WAIT			: 9,
	LOGIST_ACCEPTED		: 10,
	LOGIST_DONE			: 11,
	COURIER_WAIT		: 12,
	COURIER_ACCEPTED	: 13,
	COURIER_IN_ROUTE	: 14,
	COURIER_DONE		: 15,
	CANCEL				: 16,
	REFUND				: 17,
	FINISH				: 18,
	HOLD				: 19,
	HIDE				: 20,
	ARCHIVE				: 21,
	WAITING_USER_ADDED	: 22,
	WAITING_USER_PAID	: 23,
	ROBOT_PREPARE		: 24,
	KIOSK_PREPARE		: 25
};
var eventType = {
	LOGIN			: 0,
	USER			: 1,
	CLIENT			: 2,
	DISCOUNT		: 3,
	PROMOCODE		: 4,
	CATEGORY		: 5,
	SECTION			: 6,
	PRODUCT			: 7,
	COURIER			: 8,
	CLIENT_ADDRESS	: 9,
	PAGE			: 10,
	AD				: 11,
	CONTENT			: 12,
	DELIVERY_AREA	: 13,
	SETTINGS		: 14,
	ORDER			: 15,
	CLIENT_DISCOUNT	: 16,
	ORDER_STATUS	: 17,
	TRANSACTIOIN	: 18,
	STORIES			: 19,
	COURIER_ORDERS	: 20,
	ORDER_ITEM		: 21,
	CLIENT_CALL		: 22,
	CLIENT_PROMOCODE: 23,
	ORDER_CHECK		: 24,
	ORDER_MONEY		: 25,
	COURIER_ROUTE	: 26,
	AREA			: 27,
	FEEDBACK		: 28
};
var transactionStatus = {
	ADD				: 0,
	FINISH			: 1
};
var transactionPaymentSource = {
	UNKNOW			: 0,
	SBERBANK		: 1,
	CLOUDPAYMENTS	: 2,
	TINKOFF			: 3
};
var addressType = {
	APPARTMENTS	: 0,
	HOUSE		: 1,
	OFFICE		: 2
};

// jquery extends

$.post = function(url, data, callback, error) {
	return $.ajax({
		url: url,
		type: 'POST',
		processData: false,
		success: callback,
		error: error,
		data: JSON.stringify(data),
		/*headers: { 'authentication' : $.cookie('token') },*/
		headers: { 'authentication' : apiKey },
		dataType: 'json',
		contentType:'application/json; charset=utf-8'
	});
};

jQuery.extend({
	string2object: function (str) {
		return (str || document.location.search).replace(/(^\?)/, '').split('&').map(function (n) { return n = n.split('='), this[n[0]] = n[1], this }.bind({}))[0];
	}
});

jQuery.extend({
    simpleMessages: function(text, options) {
		options = options || {}
		$('body').append('<div class="box-message">' + text + '</div>');
		var $m = $('.box-message');
		if (options.success) $m.addClass('box-message-success');
		if (options.error) $m.addClass('box-message-error');
		$m.fadeIn(function() {
			setTimeout(function() {
				$m.fadeOut(function() {
					$m.remove();
				});
			}, options.timeout || 3000);
		});
		return false;
    }
});

// others

function modalClose(id) {
	if (id) $('#' + id).arcticmodal('close');
	else $.arcticmodal('close');
	return false;
}

function modalOpen(id, callback) {
	$('#' + id).arcticmodal({closeOnOverlayClick:false});
	if (callback) callback();
	return false;
}

function modalErrorOpen(text, adds) {
	if (text) {
		var $panel = $('#error-panel');
		$panel.find('.error-text').html(`<p>${text}</p>`);
		$panel.find('.adds-panel').empty().html(adds||'');
	}
	modalOpen('error-panel');
}
function modalSuccessOpen(text, adds) {
	if (text) {
		var $panel = $('#success-panel');
		$panel.find('.success-text').html(`<p>${text}</p>`);
		$panel.find('.adds-panel').empty().html(adds||'');
	}
	modalOpen('success-panel');
}

function phoneNormalize(phone, isfull) {
	if (phone) {
		phone = phone.replace(/\s+/gi, '');
		phone = phone.replace(/-/gi, '');
		phone = phone.replace(/\(/gi, '');
		phone = phone.replace(/\)/gi, '');
		phone = phone.replace(/\+/gi, '');
		phone = phone.replace(/[^0-9]+/, '');
		if (isfull) {
			if (phone) phone = phone.length < 11 ? '' : phone;
		}
		if (phone && phone[0] === '8') phone = phone.substr(1);
		if (phone && phone[0] !== '7') phone = '7' + phone;
	}
	return phone || null;
}

function phoneFormatter(phone) {
	if (phone) {
		var len = phone.length;
		phone = phone.slice(0,11);
		if (len <= 4) return phone.replace(/(\d)(\d{1,3})/, '+$1 ($2');
		if (len > 4 && len <= 7) return phone.replace(/(\d)(\d{1,3})(\d{1,3})/, '+$1 ($2) $3');
		if (len > 7 && len <= 9) return phone.replace(/(\d)(\d{1,3})(\d{1,3})(\d{1,2})/, '+$1 ($2) $3-$4');
		if (len > 9) phone = phone.replace(/(\d)(\d{1,3})(\d{1,3})(\d{1,2})(\d{1,2})/, '+$1 ($2) $3-$4-$5');
	}
	return phone;
}

function moneyFormater(amount) {
	return amount ? amount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$& ').replace('.00', '') : 0;
}

function dataByIdGet(d, id) {
	var t = {};
	$.each(d, function(i, v) {
		if (v.id === parseInt(id)) t = v;
	});
	return t;
}

function formValidate(e) {
	var el =  e.target;
	var $form = $(el).closest('form'),
		$er = $(el).parent().find('.hint-error'),
		hint = $er.data('hint'),
		errorText = '', isSuccess = false;
	switch (el.name) {
		case 'startDate':
			if (el.value.length === 0) errorText = 'Заполните поле';
			break;
		case 'endDate':
			if (el.value.length === 0) errorText = 'Заполните поле';
			break;
		case 'duration':
			if (el.value.length === 0) errorText = 'Заполните поле';
			break;
		case 'category':
			if (el.value.length === 0) errorText = 'Заполните поле';
			break;
		case 'fullname':
			if (el.value.length === 0) errorText = 'Заполните поле';
			break;
		case 'addressFrom':
			if (el.value.length === 0) errorText = 'Заполните поле';
			break;
		case 'addressTo':
			if (el.value.length === 0) errorText = 'Заполните поле';
			break;
		case 'phone':
			if (el.value.length === 0) errorText = 'Заполните поле';
			else if (!/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/.test(el.value)) errorText = 'Неверный формат номера телефона';
			else isSuccess = true;
			break;
		case 'email':
			if (el.value.length === 0) errorText = 'Заполните поле';
			else if (!/^\S+@\S+\.\S+$/.test(el.value)) errorText = 'Неверный формат эл. почты';
			else isSuccess = true;
			break;
		case 'password':
			if (el.value.length === 0) errorText = 'Заполните поле';
			else if (el.value.length < 6) errorText = 'Слишком короткий пароль';
			else isSuccess = true;
			break;
		case 'password2':
			if (el.value.length === 0) errorText = 'Заполните поле';
			else if (el.value.length < 6) errorText = 'Слишком короткий пароль';
			else if (el.value !== $form.find('[name=password]').val()) errorText = 'Пароли не совпадают';
			else isSuccess = true;
			break;
		case 'smscode':
			if (this.value.length > 4) this.value = this.value.slice(0,4);
			if (el.value.length === 0) errorText = 'Заполните поле';
			else if (el.value.length !== 4) errorText = 'Код должен быть из 4 цифр';
			else isSuccess = true;
			break;
	}
	if (errorText) $(el).attr('iserror', true);
	else $(el).removeAttr('iserror');
	if (isSuccess) $(el).attr('issuccess', true);
	else $(el).removeAttr('issuccess');
	$er.text(errorText||(hint||''));
}

function formSubmit(type, callback, isclose) {
	$(`#${type}-panel form input`).trigger('keyup');
	var $form = $(`#${type}-panel form`);
	if ($form.find('[iserror=true]').length === 0) {
		if (isclose === true || isclose === undefined)
			modalClose();
		if (callback) callback();
	}
	return false;
}

function errorCheck(el, hint, islabel, iserror) {
	if (!el.val()) {
		if (islabel) el.attr('iserror', true);
		if (hint) errorHitSet(el, hint);
		return true;
	}
	return iserror || false;
}

function errorRegexCheck(el, hint, islabel, iserror, type, value) {
	switch (type) {
		case 'email':
			if (!/^\S+@\S+\.\S+$/.test(el.val())) {
				if (islabel) el.attr('iserror', true);
				if (hint) errorHitSet(el, hint);
				return true;
			}
			break;
		case 'phone':
			var phone = phoneFormatter(phoneNormalize(el.val()));
			if (!/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/.test(phone)) {
				if (islabel) el.attr('iserror', true);
				if (hint) errorHitSet(el, hint);
				return true;
			}
			break;
		case 'password':
			if (el.val().length < 6) {
				if (islabel) el.attr('iserror', true);
				if (hint) errorHitSet(el, hint);
				return true;
			}
			break;
		case 'password2':
			if (el.val() !== value) {
				if (islabel) el.attr('iserror', true);
				if (hint) errorHitSet(el, hint);
				return true;
			}
			break;
	}
	return iserror || false;
}

function errorHitSet(el, text) {
	if (text) el.after(`<div class="error-hint">${text}</div>`);
	return true
}

function dateSegmentsGet(date) {
	date = date || new Date();
	return {
		year:date.getFullYear(),
		month:date.getMonth() + 1,
		day:date.getDate(),
		hour:date.getHours(),
		minutes:date.getMinutes(),
		seconds:date.getSeconds()
	};
}

function menuShow() {
	var $ctx = $('.mobile-menu');
	if ($ctx.hasClass('close')) {
		$('body').addClass('no-overflow');
		$ctx.removeClass('close');
	}
	else {
		$('body').removeClass('no-overflow');
		$ctx.addClass('close');
	}
	return false;
}

function isMobile() {
	return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

function isiPad() {
	return navigator.userAgent.match(/Mac/) && navigator.maxTouchPoints && navigator.maxTouchPoints > 2 && !(isMobile());
}

var tsHour = 60 * 60, tsDay = tsHour * 24;

function dateGet(ts, options) {
	var d = new Date(typeof ts === 'string' ? ts : ts*1000);
	var months = {
		short:	['янв','фев','мар','апр','май','июн','июл','авг','сен','окт','ноя','дек'],
		full:	['января','февраля','марта','апреля','мая','июня','июля','августа','сентября','октября','ноября','декабря']
	};
	var weekdays = ['понедельник','вторник','среда','четверг','пятница','суббота','воскресенье'];
	options = options || {};
	var m = d.getMonth(), day = d.getDate(), year = d.getFullYear(), separator = '.', yearLetter = '', yearSeparator = '';
	if (options.showMonthFullName) {
		m = months.full[m];
		separator = ' ';
	}
	else if (options.showMonthShortName) {
		m = months.short[m];
		separator = ' ';
	}
	else {
		m = m + 1;
		m = m > 9 ? m : `0${m}`;
		day = day > 9 ? day : `0${day}`;
	}
	var time = '';
	if (options.showTime) {
		var h = d.getHours(), min = d.getMinutes(), s = d.getSeconds();
		h = h === 0 ? '00' : h;
		min = min > 9 ? min : `0${min}`;
		s = s > 9 ? s : `0${s}`;
		s = options.showSeconds ? `:${s}` : '';
		time = `, ${h}:${min}${s}`;
	}
	yearSeparator = options.yearSeparator ? `${options.yearSeparator} ` : separator;
	yearLetter = options.yearLetter ? ` ${options.yearLetter} ` : '';
	if (options.yearHide) {
		year = '';
		yearLetter = '';
		yearSeparator = '';
	}
	if (options.neerCheck) {
		var istoday = isToday(d), isyestoday = isYestoday(ts), istomorrow = isTomorrow(ts), isweek = isWeek(ts);
		if (istoday || isyestoday || istomorrow || isweek) {
			m = '';
			day = '';
			separator = '';
			year = '';
			yearLetter = '';
			yearSeparator = '';
			if (isweek) {
				var weekDay = new Date(ts*1000).getDay();
				day = weekdays[weekDay === 0 ? 6 : weekDay - 1];
			}
			if (istoday) day = 'сегодня';
			if (isyestoday) day = 'вчера';
			if (istomorrow) day = 'завтра';
		}
	}
	return `${day}${separator}${m}${yearSeparator}${year}${yearLetter}${time}`.trim();
}

function isToday(date) {
	var today = new Date();
	return date.getDate() === today.getDate() && date.getMonth() === today.getMonth() && date.getFullYear() === today.getFullYear();
}
function isYestoday(ts) {
	var today = todayGet();
	var yestoday = today - tsDay;
	return ts < today && ts >= yestoday;
}
function isTomorrow(ts) {
	var today = todayGet();
	var tomorrow = today + (tsDay * 2);
	return ts >= (today + tsDay) && ts < tomorrow;
}

function isWeek(ts) {
	var today = todayGet();
	return ts >= (today - (tsDay * 7)) && ts < today;
}

function isFuture(ts) {
	return new Date(ts*1000) > new Date();
}

function todayGet() {
	var now = new Date();
	return Math.round(new Date(now.getFullYear(), now.getMonth(), now.getDate()).getTime() / 1000);
}

function timestampGet(date) {
	return Math.round(date.getTime() / 1000);
}

function zeroPad(num, places) {
	return String(num).padStart(places, '0');
}