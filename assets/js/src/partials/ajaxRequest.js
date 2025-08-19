/* global zypentoWooWishlist, jQuery */
const ajaxRequest = (data, onSuccess, onFailure) => {

    var nonce = '';
    var wpRestNonce = '';

    if ( 'undefined' !== typeof zypentoWooWishlist ) {

        if ( Object.prototype.hasOwnProperty.call(zypentoWooWishlist, 'nonce') ) {
            nonce = zypentoWooWishlist.nonce;
        }

        if ( Object.prototype.hasOwnProperty.call(zypentoWooWishlist, 'wpRestNonce') ) {
            wpRestNonce = zypentoWooWishlist.wpRestNonce;
        }

    }

    data.sendData['nonce'] = nonce;
    console.log(data);

    jQuery.ajax({

        type: 'POST',
        url: data.url,
        data: data.sendData,
        beforeSend: function (xhr) {
            xhr.setRequestHeader('X-WP-Nonce', wpRestNonce);
        },
        timeout: data.timeout,
        success: function(jsonData) { console.log(jsonData);

            onSuccess(jsonData);

        },
        error: function(xhr, status, error) { console.log( xhr, status, error );

            onFailure(xhr, status, error);

        },

    });

}

export default ajaxRequest;
