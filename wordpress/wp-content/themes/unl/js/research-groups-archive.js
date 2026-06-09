(function ($) {
	'use strict';

	var config = window.unlResearchGroupsArchive || {};
	var $form = $('.js-research-groups-filter');
	var $results = $('.js-research-groups-results');
	var $clearButton = $('.js-research-groups-clear');
	var request = null;

	if (!$form.length || !$results.length || !config.ajaxUrl) {
		return;
	}

	function getFilters() {
		return {
			name: $.trim($form.find('[name="name"]').val() || ''),
			research_area: $form.find('[name="research_area"]').val() || '',
			location: $form.find('[name="location"]').val() || '',
		};
	}

	function hasActiveFilters(filters) {
		filters = filters || getFilters();

		return !!(filters.name || filters.research_area || filters.location);
	}

	function updateClearButton(filters) {
		var isActive = hasActiveFilters(filters);

		$form.toggleClass('is-filter-active', isActive);

		if ($clearButton.length) {
			$clearButton.prop('hidden', !isActive);
		}
	}

	function buildUrl(filters) {
		var url = new URL(config.archiveUrl || window.location.href);
		var params = url.searchParams;

		params.delete('name');
		params.delete('research_area');
		params.delete('location');

		if (filters.name) {
			params.set('name', filters.name);
		}

		if (filters.research_area) {
			params.set('research_area', filters.research_area);
		}

		if (filters.location) {
			params.set('location', filters.location);
		}

		url.search = params.toString();
		return url.toString();
	}

	function syncUrl(filters, replace) {
		var nextUrl = buildUrl(filters);

		if (replace) {
			window.history.replaceState({ filters: filters }, '', nextUrl);
			return;
		}

		if (nextUrl !== window.location.href) {
			window.history.pushState({ filters: filters }, '', nextUrl);
		}
	}

	function setLoading(isLoading) {
		$form.toggleClass('is-loading', isLoading);
		$results.toggleClass('is-loading', isLoading);
	}

	function fetchResults(filters, replaceHistory) {
		if (request && request.readyState !== 4) {
			request.abort();
		}

		setLoading(true);
		syncUrl(filters, !!replaceHistory);
		updateClearButton(filters);

		request = $.ajax({
			url: config.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: config.action,
				nonce: config.nonce,
				name: filters.name,
				research_area: filters.research_area,
				location: filters.location,
			},
		})
			.done(function (response) {
				if (!response || !response.success || !response.data) {
					return;
				}

				$results.html(response.data.html || '');
			})
			.fail(function (_jqXHR, textStatus) {
				if (textStatus === 'abort') {
					return;
				}
			})
			.always(function () {
				setLoading(false);
			});
	}

	function clearFilters() {
		$form.find('[name="name"]').val('');
		$form.find('[name="research_area"]').val('');
		$form.find('[name="location"]').val('');

		fetchResults(getFilters(), false);
	}

	$form.on('submit', function (event) {
		event.preventDefault();
		fetchResults(getFilters(), false);
	});

	$clearButton.on('click', function (event) {
		event.preventDefault();
		clearFilters();
	});

	window.addEventListener('popstate', function () {
		var url = new URL(window.location.href);
		var filters = {
			name: url.searchParams.get('name') || '',
			research_area: url.searchParams.get('research_area') || '',
			location: url.searchParams.get('location') || '',
		};

		$form.find('[name="name"]').val(filters.name);
		$form.find('[name="research_area"]').val(filters.research_area);
		$form.find('[name="location"]').val(filters.location);

		fetchResults(filters, true);
	});

	updateClearButton(getFilters());
	syncUrl(getFilters(), true);
})(jQuery);
