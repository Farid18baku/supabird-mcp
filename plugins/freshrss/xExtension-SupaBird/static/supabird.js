'use strict';

(function () {
	let config;
	const pending = new Set();

	const escapeHtml = (text) => String(text).replace(/[&<>"']/g, (c) => '&#' + c.charCodeAt(0) + ';');

	const notify = (message, ok) => {
		if (typeof openNotification === 'function') {
			openNotification(escapeHtml(message), ok ? 'good' : 'bad');
			// FreshRSS puts it at the top of the page: keep ours in view when scrolled down to an article.
			// The next openNotification() resets the classes.
			const box = document.getElementById('notification');
			if (box) {
				box.classList.add('supabird-note');
			}
		}
	};

	const setBusy = (id, busy) => {
		const flux = document.getElementById('flux_' + id);
		if (flux) {
			flux.querySelectorAll('.supabird-button').forEach((button) => {
				button.disabled = busy;
			});
		}
	};

	const send = async (id, scheduledAt) => {
		if (pending.has(id)) {
			return;
		}
		pending.add(id);
		setBusy(id, true);
		notify(config.i18n.sending, true);
		let result = { ok: false, message: config.i18n.failed };
		try {
			const response = await fetch(config.url, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
				body: JSON.stringify({ _csrf: context.csrf, id: id, scheduled_at: scheduledAt || '' }),
			});
			const json = await response.json();
			if (typeof json.message === 'string') {
				result = json;
			}
		} catch (e) {
			// result already says it failed
		}
		pending.delete(id);
		setBusy(id, false);
		// Make room for the answer: FreshRSS shows one notification at a time
		if (typeof closeNotification === 'function') {
			closeNotification();
			notification_working = false;
		}
		notify(result.message, result.ok);
	};

	const element = (tag, className, text) => {
		const node = document.createElement(tag);
		if (className) {
			node.className = className;
		}
		if (text) {
			node.textContent = text;
		}
		return node;
	};

	const askTime = (id) => {
		const dialog = element('dialog', 'supabird-dialog');
		const form = element('form');
		form.method = 'dialog';
		const label = element('label', '', config.i18n.schedule_when);
		const input = element('input');
		input.type = 'datetime-local';
		input.required = true;
		label.append(input);
		const confirm = element('button', 'btn btn-important', config.i18n.schedule_confirm);
		confirm.type = 'submit';
		const cancel = element('button', 'btn', config.i18n.cancel);
		cancel.type = 'button';
		cancel.addEventListener('click', () => dialog.close());
		form.append(element('h2', '', config.i18n.schedule_title), label, confirm, cancel);
		form.addEventListener('submit', (ev) => {
			ev.preventDefault();
			const date = new Date(input.value);
			if (!ev.isTrusted || Number.isNaN(date.getTime()) || date.getTime() <= Date.now()) {
				input.setCustomValidity(config.i18n.no_time);
				input.reportValidity();
				return;
			}
			dialog.close();
			send(id, date.toISOString());
		});
		input.addEventListener('input', () => input.setCustomValidity(''));
		// Keys typed in the dialog are not FreshRSS shortcuts
		dialog.addEventListener('keydown', (ev) => ev.stopPropagation());
		dialog.addEventListener('close', () => dialog.remove());
		dialog.append(form);
		document.body.append(dialog);
		dialog.showModal();
	};

	// A listener on each button we make, never on a class or attribute: an article can't imitate the button
	const makeButton = (id, title, image, tag, action) => {
		const button = element('button', 'item-element as-link supabird-button');
		button.type = 'button';
		button.title = title;
		button.setAttribute('aria-label', title);
		button.disabled = pending.has(id);
		const icon = element('img', 'icon');
		icon.src = image;
		icon.alt = '';
		button.append(icon);
		button.addEventListener('click', (ev) => {
			ev.preventDefault();
			ev.stopPropagation();
			if (ev.isTrusted) {
				action(id);
			}
		});
		// FreshRSS's own classes for its read and favourite icons give ours the same size and spacing
		const item = element(tag, 'item manage supabird');
		item.append(button);
		return item;
	};

	// The list of the normal and reading views, and the panel of the global view
	const ARTICLES = '#stream > .flux, #panel > .flux';

	// Only the bars FreshRSS itself draws, never anything inside the article's text
	const BARS = ':scope > ul.flux_header, :scope > .flux_content > footer > ul.bottom, ' +
		':scope > .flux_content > .content > header > .article-header-topline';

	const addButtons = () => {
		document.querySelectorAll(ARTICLES).forEach((flux) => {
			const id = flux.dataset.entry;
			flux.querySelectorAll(BARS).forEach((bar) => {
				if (!id || bar.querySelector(':scope > .supabird')) {
					return;
				}
				const top = bar.classList.contains('article-header-topline');
				// In the reading view's top bar, the icons come before the feed's name: the first item without "manage"
				const before = bar.querySelector(top ? ':scope > .item:not(.manage)' :
					':scope > li.website, :scope > li.thumbnail, :scope > li.titleAuthorSummaryDate, :scope > li.share');
				const tag = top ? 'div' : 'li';
				const items = [makeButton(id, config.i18n.save, config.icon, tag, (entry) => send(entry, ''))];
				if (config.schedule) {
					items.push(makeButton(id, config.i18n.schedule, config.clock, tag, askTime));
				}
				items.forEach((item) => bar.insertBefore(item, before));
			});
		});
	};

	const onKey = (ev) => {
		if (!ev.isTrusted || ev.repeat || ev.ctrlKey || ev.metaKey || ev.altKey || ev.shiftKey ||
			ev.target.closest('input, select, textarea, dialog, [contenteditable]') || location.hash.startsWith('#dropdown-')) {
			return;
		}
		if (ev.key.toLowerCase() === config.shortcut) {
			const flux = document.querySelector('#stream > .flux.current, #panel > .flux.current');
			if (flux && flux.dataset.entry) {
				ev.preventDefault();
				send(flux.dataset.entry, '');
			}
		}
	};

	const start = () => {
		config = context.extensions && context.extensions.supabird;
		if (!config) {
			return;
		}
		addButtons();
		// Articles loaded later, and the global view's panel
		new MutationObserver(addButtons).observe(document.body, { childList: true, subtree: true });
		if (config.shortcut) {
			document.addEventListener('keydown', onKey);
		}
	};

	if (window.context && window.context.extensions) {
		start();
	} else {
		document.addEventListener('freshrss:globalContextLoaded', start, { once: true });
	}
}());
