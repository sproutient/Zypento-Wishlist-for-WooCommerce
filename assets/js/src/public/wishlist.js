import ajaxRequest from "../partials/ajaxRequest";


(function( $ ) {
	'use strict';

	$(function () {

        $('.zypento-wishlist-icon-container .zypento-wishlist-icon').on('click', function(){

            var el = $(this);
            var parent = el.closest('.zypento-wishlist-icon-container');
            var messageEl = parent.find('.zypento-wishlist-message');
            var spinner = parent.find('.zypento-wishlist-spinner');
            var status = parent.attr('data-status');

            if ( 'added' === status ) {
                return;
            }

            if (
                'undefined' === typeof zypentoWooWishlist ||
                ! Object.prototype.hasOwnProperty.call(zypentoWooWishlist, "userLoggedIn")
            ) {
                messageEl.text(zypentoWooWishlist.labels.error).css({'display':'block'});
                return;
            }

            console.log( zypentoWooWishlist.userLoggedIn );

            if ( ! zypentoWooWishlist.userLoggedIn ) {
                messageEl.text(zypentoWooWishlist.labels.login).css({'display':'block'});
                return;
            }

            messageEl.text('').css({'display':'none'});
            spinner.css({'display':'inline-block'});

            var addItem = {};

            addItem['url'] = zypentoWooWishlist.api.add;

            addItem['sendData'] = {
                'product' : zypentoWooWishlist.product,
            };

            ajaxRequest(
                addItem,
                function(jsonData){
                    if (
                        Object.prototype.hasOwnProperty.call(jsonData, "result") &&
                        jsonData.result
                    ) {
                        messageEl.text(zypentoWooWishlist.labels.added).css({'display':'block'});
                        spinner.css({'display':'none'});
                        parent.attr('data-status', 'added');
                    } else {
                        messageEl.text(zypentoWooWishlist.labels.error).css({'display':'block'});
                        spinner.css({'display':'none'});
                    }
                },
                function(jsonData){
                    messageEl.text(zypentoWooWishlist.labels.error).css({'display':'block'});
                    spinner.css({'display':'none'});
                }
            );

        });

        $('.zypento-wishlist-item-delete').on('click', function(){

            var el = $(this);
            var parent = el.closest('.zypento-wishlist-item');
            var spinner = parent.find('.zypento-wishlist-item-spinner');
            var key = parent.attr( 'data-key' );
            var messageEl = parent.find('.zypento-wishlist-item-message');

            console.log( key );

            messageEl.text('').css({'display':'none'});

            if ( '' === key || null === key || undefined === key ) {
                messageEl.text(zypentoWooWishlist.labels.error).css({'display':'block'});
                return;
            }

            spinner.css({'display':'inline-block'});

            var removeItem = {};

            removeItem['url'] = zypentoWooWishlist.api.remove;

            removeItem['sendData'] = {
                'key' : key,
            };

            ajaxRequest(
                removeItem,
                function(jsonData){
                    if (
                        Object.prototype.hasOwnProperty.call(jsonData, "result") &&
                        jsonData.result
                    ) {
                        parent.remove();
                    } else {
                        messageEl.text(zypentoWooWishlist.labels.error).css({'display':'block'});
                        spinner.css({'display':'none'});
                    }
                },
                function(){
                    messageEl.text(zypentoWooWishlist.labels.error).css({'display':'block'});
                    spinner.css({'display':'none'});
                }
            );

        });

    });

})( jQuery );
