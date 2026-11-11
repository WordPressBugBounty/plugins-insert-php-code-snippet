	jQuery(document).ready(function() {
		jQuery('#xyz_ips_system_notice_area').animate({
			opacity : 'show',
			height : 'show'
		}, 500);

		jQuery(document).on(
			'click',
			'#xyz_ips_system_notice_area_dismiss',
			function () {
			jQuery('#xyz_ips_system_notice_area').animate({
				opacity : 'hide',
				height : 'hide'
			}, 500);
			}
		  );

		jQuery('.xyz_ips_up_button').on('click', function (e) {
			e.stopPropagation();
			var $button = jQuery(this);
			var $menu = jQuery('.xyz_ips_menu_links');
			var isOpen = $menu.is(':visible');
			$menu.slideToggle(200);
			jQuery('body').toggleClass('xyz-ips-menu-open', !isOpen);
			$button.attr('aria-expanded', !isOpen);
			$menu.attr('aria-hidden', isOpen);
		});
		jQuery(document).on('click', function (e) {
			if (!jQuery(e.target).closest('.xyz_ips_quick_links').length) {
				jQuery('.xyz_ips_menu_links').slideUp(150).attr('aria-hidden', true);
				jQuery('body').removeClass('xyz-ips-menu-open');
				jQuery('.xyz_ips_up_button').attr('aria-expanded', false);
			}
		});
		let ips_deactivateURL = '';
		jQuery(document).on('click', '.xyz-ips-deactivate-link', function(e) {
			e.preventDefault();
			ips_deactivateURL = jQuery(this).attr('href');
			jQuery('#xyz-ips-modal').fadeIn();
		});
		jQuery('#xyz-ips-proceed-deactivate').on('click', function() {
			window.location.href = ips_deactivateURL;
		});
		jQuery('#xyz-ips-cancel-deactivate').on('click', function() {
			jQuery('#xyz-ips-modal').fadeOut();
		});
	});
