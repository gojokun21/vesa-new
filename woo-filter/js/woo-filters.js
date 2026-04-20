// Woocommerce Filters
/*
* All the JS code required for the filter bar(desktop) / accordion(mobile)
*
*  Vesa_Woo.filter:
*       - drop-down / accordion events
*       - mobile accordion filters screen
*       - Includes third-party script ion.rangeSlider for the price range slider
*           on 'Pret' drop-down/accordion
*   Vesa_Woo.navigation:
*       - sticky filter bar
* */

var Vesa_Woo = Vesa_Woo || {};
( function ( $ ) {
    "use strict";

    // Filter Bar / Accordion Events
    Vesa_Woo.filter = {
        _isTouch: ( !!( "ontouchstart" in window ) ? true : false ),
        _filter: '',
        _filterReset: '',
        _defaultMobileSize: 990,
        _ajaxRequest: "",

        domLoaded: function () {
            this._filterWrapper = $('.vesa-woo-filters-wrapper');
            this._filter = $('.vesa-woo-filters-holder');
            this._filterReset = $( '.vesa-filter-type.filter-reset' );
            this.pricesRangeSlider();
            this.onFiltersApply();
            this.onFiltersReset();
        },
        onFiltersApply: function(){
            let box_attributes = this._filter.find('.box-attr-term');
            $('#vesa-apply-filters').off( 'click' ).on('click', function(){
                let _t = $(this);
                if( !_t.hasClass('disabled') ){
                    Vesa_Woo.filter.retrieveProductsMatchingSelectedFilters( _t );
                }

            });
        },
        onFiltersReset: function(){
            Vesa_Woo.filter._filterReset.off( 'click' ).on( 'click', function ( e ) {
                let _t = $( this );
                if( !_t.hasClass( 'disabled' ) ) {
                    $( '.dropdown-filter-option.selected' ).toggleClass( 'selected', false );
                    Vesa_Woo.filter.resetButtonCheck();
                    Vesa_Woo.filter.retrieveProductsMatchingSelectedFilters( _t );
                }
            } );
        },
        /*
        Third-party ion.RangeSlider for the 'Pret' Drop-down/accordion
        */
        pricesRangeSlider: function(){
            let priceRangeSelect = $('#price-range-select'),
                sliderWrapper = $('.slider-wrapper.vesa'),
                rangeSlider = sliderWrapper.find( ".vesa-range-slider" ),
                rangeMin = sliderWrapper.find( ".min-price" ),
                rangeMax = sliderWrapper.find( ".max-price" ),
                minPrice = parseInt( rangeMin.attr( 'data-min' ) ),
                maxPrice = parseInt( rangeMax.attr( 'data-max' ) ),
                rangeSlider_instance,
                from = 0,
                to = 0;


            rangeSlider.ionRangeSlider( {
                skin: "round",
                type: "double",
                min: minPrice,
                max: maxPrice,
                from: 890,
                to: 15600,
                onStart: updateInputs,
                onChange: updateInputs
            } );

            rangeSlider_instance = rangeSlider.data( "ionRangeSlider" );

            function updateInputs( data ) {
                from = data.from;
                to = data.to;
                rangeMin.prop( "value", from );
                rangeMax.prop( "value", to );
                priceRangeSelect.attr( 'data-min', rangeMin.prop( 'value' ) ).attr( 'data-max', rangeMax.prop( 'value' ) );
            }

            // Minimum range input listener
            rangeMin.on( "input", function () {
                var val = $( this ).prop( "value" );
                // validate
                if( val < minPrice ) {
                    val = minPrice;
                } else if( val > to ) {
                    val = to;
                }

                rangeSlider_instance.update( {
                    from: val
                } );
            } );

            // Maximum range input listener
            rangeMax.on( "input", function () {
                var val = $( this ).prop( "value" );
                // validate
                if( val < from ) {
                    val = from;
                } else if( val > maxPrice ) {
                    val = maxPrice;
                }

                rangeSlider_instance.update( {
                    to: val
                } );
            } );
            priceRangeSelect.off('click').on('click', function( e ){
                let priceRangeSlider = $( '#prices-range-slider' ),
                    boxesPriceRanges = priceRangeSlider.prev(),
                    isDesktop = !Vesa_Woo.filter.isScreen_Mobile();
                boxesPriceRanges.find( '.selected' ).removeClass( 'selected' );
                //console.log( boxesPriceRanges.find( '.selected' ));
                if( isDesktop ) {
                    Vesa_Woo.filter.retrieveProductsMatchingSelectedFilters( priceRangeSlider );
                }
            });

        },
        /*
        Filters drop-down events ( desktop )
        Filters accordion events ( mobile )
        */
        filtersDropDown: function( isDesktop ){
            let _desktop_filters = $( '.vesa-filter-type:not(.mobile)' ),
                _mobile_filters = $( '.vesa-filter-type.mobile' ),
                _mobile_filters_close = $('.filters-actions .close-indicator');
            if( isDesktop === true ){
                //desktop drop-down event
                _desktop_filters.find( '.filter-header' ).off( 'click' );
                _mobile_filters.off( 'click' );
                _mobile_filters_close.off( 'click' );

                _desktop_filters.off( 'mouseleave' ).on( 'mouseenter', function () {
                    let _filter = $( this ).find( '.filter-options' );
                    if( _filter.length > 0 && !_filter.hasClass( 'active' ) ) {
                        _filter.stop().fadeIn( "200" ).addClass( 'active' );
                    }
                } );
                _desktop_filters.off('mouseleave').on( 'mouseleave', function () {
                    let _filter = $( this ).find( '.filter-options' );
                    if( _filter.length > 0 ) {
                        _filter.fadeOut( "200" ).removeClass( 'active' );
                    }
                } );

                $( 'body' ).css( 'overflow', '' );
                Vesa_Woo.navigation._filterMobileWindow.removeClass( 'active' );
            } else {
                //mobile accordion event
                _desktop_filters.off( 'mouseenter' );
                _desktop_filters.off( 'mouseleave' );

                //Main filter that opens the group of accordion filters
                _desktop_filters.find( '.filter-header' ).off( 'click' ).on( 'click', function () {
                    let _p = $(this).parent();
                    _p.toggleClass( 'active' );
                    _p.find( '.filter-options' ).attr( 'style', '' );
                } );
                _mobile_filters.off( 'click' ).on( 'click', function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    /*let _filter = $( this ).parent().find( '.vesa-filters-group' );
                    if( _filter.length > 0 ) {
                        _filter.find('.filter-options').attr('style', '');
                    }*/
                    Vesa_Woo.navigation._filterMobileWindow.toggleClass( 'active' );
                    if( Vesa_Woo.navigation._filterMobileWindow.hasClass('active') ){
                        $( 'body' ).css( 'overflow', 'hidden' );
                    } else{
                        $( 'body' ).css( 'overflow', '' );
                    }
                } );
                _mobile_filters_close.off('click').on( 'click', function () {
                    $( 'body' ).css( 'overflow', '' );
                    Vesa_Woo.navigation._filterMobileWindow.toggleClass( 'active' );
                } );
            }
            Vesa_Woo.filter.dropDownFilterOption( isDesktop );
        },

        mobileFiltersRemove: function(){
            $( '.remove-filter-term, .remove-filter-term .icon-remove').off('click').on('click', function(e){
                let _t = $(this),
                    action = 'remove' + ( _t.hasClass( 'all' ) ? '_all' : '' );
                Vesa_Woo.filter.mobileActionFiltersBar(action, _t);
            });
        },

        onUpdate: function(){
            this.mobileFiltersRemove();
        },

        // Desktop Only
        // ajax call to retrieve products matching
        // the current selected filter options ( attributes / taxonmies )
        dropDownFilterOption: function( isDesktop ){
            $('.dropdown-filter-option').off('click' ).on('click', function(){
                let _t = $( this ),
                    _type = _t.attr( 'data-box-type' );//
                if( _type === 'sort' || _type === 'price' ){
                    if( !_t.hasClass('selected') ){
                        _t.parent().find( '.selected' ).removeClass( 'selected' );
                        _t.addClass('selected');
                        if( _type === 'price' ){
                            if( !_t.hasClass( 'price-range-select' ) ){
                                $( '#price-range-select' ).removeClass( 'selected' );
                            } else{
                                $( '#price-range-select' ).parent().find('.box-select-wrapper .selected').removeClass('selected');
                            }
                        }
                        Vesa_Woo.filter.mobileActionFiltersBar( 'add', _t );
                    }
                }else{
                    _t.toggleClass( 'selected' );
                    if( _t.hasClass('selected')){
                        Vesa_Woo.filter.mobileActionFiltersBar( 'add', _t);
                    }
                }
                if( isDesktop ){
                    Vesa_Woo.filter.retrieveProductsMatchingSelectedFilters( _t );
                }
                Vesa_Woo.filter.resetButtonCheck();
            });
        },
        resetButtonCheck: function(){
            let filtersSelected = $('.dropdown-filter-option.selected');
            if( filtersSelected.length > 0 ){
                Vesa_Woo.filter._filterReset.toggleClass( 'active', true );
                $( '.vesa-woo-filters > .vesa-filters-group' ).toggleClass( 'reset-active', true );
            } else{
                Vesa_Woo.filter._filterReset.toggleClass( 'active', false );
                $( '.vesa-woo-filters .vesa-filters-group' ).toggleClass( 'reset-active', false );
            }
        },
        mobileActionFiltersBar: function( action, selectedFilter ){
            let cloneBoxes = $( '#clone-filters-mobile' ).find( '> :first-child' ).clone(),
                mobileFiltersSlected = $( '.group-filters-mobile' ),
                filtersBoxWrapper = mobileFiltersSlected.find( '.box-select-wrapper' );
            if( action === 'add' ){
                cloneBoxes.find( '.label' ).append( selectedFilter.text() );
                cloneBoxes.attr( 'data-box-type', selectedFilter.attr( 'data-box-type' ) ).attr( 'data-slug', selectedFilter.attr( 'data-slug' ) );
                filtersBoxWrapper.prepend( cloneBoxes ).removeClass( 'empty' );
                mobileFiltersSlected.removeClass( 'empty' );
                Vesa_Woo.filter.onUpdate();
            } else if( action === 'remove' ){
                selectedFilter.remove();
                let attr = '[data-box-type=' + selectedFilter.attr( 'data-box-type' ) + ']' +
                            '[data-slug=' + selectedFilter.attr( 'data-slug' ) + ']';
                $( '.dropdown-filter-option' + attr ).removeClass('selected');
            } else if( action === 'remove_all' ){
                filtersBoxWrapper.find( '.remove-filter-term:not(.all)' ).remove();
                $('.dropdown-filter-option').removeClass( 'selected' );
            }


            if( mobileFiltersSlected.children().length > 1 ){
                Vesa_Woo.navigation._filterMobileWindow.find('.filters-actions').attr('data-active-filters', 'true');
            } else{
                filtersBoxWrapper.addClass( 'empty' );
                mobileFiltersSlected.addClass( 'empty' );
            }
        },
        retrieveProductsMatchingSelectedFilters: function( target ){
            let data = { default_tax: '', attributes: {}, taxonomies: [], price:[], sort:'' },
                emptyData = true,
                defaultTaxonomy = $( '.vesa-woo-filters' ).attr( 'data-default' );
            data.default_tax = defaultTaxonomy;
            $( '.dropdown-filter-option.selected' ).each( function ( id, inst ) {
                inst = $( inst );
                let parent_attr = inst.parent().attr('data-attr'),
                    taxonomy_type = inst.attr( 'data-box-type' );
                if( taxonomy_type === 'attributes' ){
                    if( typeof data[taxonomy_type][parent_attr] === 'undefined' ) {
                        data[taxonomy_type][parent_attr] = [];
                    }
                    data[taxonomy_type][parent_attr].push( inst.attr( 'data-slug' ) );
                    emptyData = false;
                } else if( taxonomy_type === 'price' ) {
                    data[taxonomy_type].push( [ inst.attr( 'data-min' ), inst.attr( 'data-max' ) ] );
                    emptyData = false;
                }else if( taxonomy_type === 'sort' ){
                    data[taxonomy_type] = inst.attr( 'data-sort' );
                }else{
                    data[taxonomy_type].push( inst.attr( 'data-slug' ) );
                    emptyData = false;
                }
            } );
            if( emptyData || ( data.taxonomies.length === 0 && $.isEmptyObject( data.attributes ) ) ){
                data.taxonomies.push( defaultTaxonomy );
            }
            if( data.sort === '' ){
                data.sort = 'default';
            }

            //ajaxCall
            if( !target.hasClass( 'disabled' ) ) {
                if( !$( 'body' ).hasClass( 'mobile-size' ) || target.hasClass( 'apply-filters' ) ) {
                    Vesa_Woo.filter.ajaxCall(
                        'vesa_filter_products',
                        data,
                        target,
                        'ajax_done_vesa_retrieveFilteredProducts',
                        []
                    );
                }
            }
        },
        help_checkUndefinedKey: function(obj, key){
            if( obj[key] === 'undefined' ) {
                obj[key] = [];
            }
        },
        // Ajax done - show filtered products
        ajax_done_vesa_retrieveFilteredProducts: function ( args, response, animationTarget ) {
            this.ajax_request_loading( 'off', animationTarget );
            let data = response.data;
            if( data.status === 'success' ){
                let wrapp = $( data.html );
                wrapp.find( '.price' ).each( function () {
                    $( this ).nextUntil( '.add-to-cart-container' ).andSelf().wrapAll( '<div class="attr_price_box"></div>' );
                } );
                $('ul.products').empty().append( wrapp);
            }
            if( Vesa_Woo.filter.isScreen_Mobile() ){
                $( 'body' ).css( 'overflow', '' );
                Vesa_Woo.navigation._filterMobileWindow.toggleClass( 'active' );
            }
            //console.log( 'ajax_done_vesa_retrieveFilteredProducts ::', data.html );
        },
        //check if screen is mobile size
        //default 600
        isScreen_Mobile: function(){
            return $( window ).width() <= Vesa_Woo.filter._defaultMobileSize;
        },
        ajaxCall: function ( action, data, animationTarget, onCompleteMethod = '', onCompleteArgs = '' ) {
            this.ajax_request_loading( 'on', animationTarget );
            Vesa_Woo.filter._ajaxRequest = $.ajax( {
                    url: woo_filter_ajax_url.ajax_url,
                    type: "POST",
                    data: {
                        action: action,
                        nonce: woo_filter_ajax_url.nonce,
                        data: data,
                    },
                    dataType: "html",
                    onCompleteMethod: onCompleteMethod,
                    dataFilter: function ( data, dataType ) {
                        //console.log(data);
                        return data = {
                            data: $.parseJSON( data ),
                            onCompleteMethod: onCompleteMethod,
                            onCompleteArgs: onCompleteArgs,
                            animationTarget: animationTarget,
                            dataType: 'json'
                        };
                    }
                }
            );
            Vesa_Woo.filter.ajaxRequestFail( Vesa_Woo.filter._ajaxRequest );
            Vesa_Woo.filter._ajaxRequest.done( function ( response ) {
                if( response.action === '' ) {

                }
                if( response.onCompleteMethod !== '' ) {
                    Vesa_Woo.filter[response.onCompleteMethod]( response.onCompleteArgs, response, response.animationTarget );
                }

            } );
        },
        ajaxRequestFail: function ( request, parent, instance, args ) {
            request.fail( function ( jqXHR, exception ) {
                var message = "";
                if( jqXHR.status === 0 ) {
                    message = "Internet not working! Verify network connection!";
                } else if( jqXHR.status == 404 ) {
                    message = "[404] - Requested page not found. Check that files are on the server!";
                } else if( jqXHR.status == 500 ) {
                    message = "[500] - Internal Server Error!";
                } else if( exception === 'parsererror' ) {
                    message = "Requested JSON parse failed!";
                } else if( exception === 'timeout' ) {
                    message = "Time out error!";
                } else if( exception === 'abort' ) {
                    message = "Ajax request aborted!";
                } else {
                    message = "Uncaught Error: " + jqXHR.responseText;
                }
                console.log( 'ajaxRequestFail', message );
            } );
        },
        ajax_request_loading: function( state, instance ){
            if( state === 'on' ) {
                instance.append( '<div class="vesa-ajax-progress"><span class="v-ajax-loader"></span></div>' ).addClass( 'disabled', true );
            } else if( state === 'off') {
                instance.removeClass( 'disabled' );
                let ajax_progress = instance.find( '> .vesa-ajax-progress' );
                if( ajax_progress.length > 0){
                    ajax_progress.fadeOut( "200", function () {
                        ajax_progress.remove();
                    } );
                }
            }
        },
        windowResize: function(){
            clearTimeout( Vesa_Woo.navigation._resizeTimeout );
            Vesa_Woo.navigation._resizeTimeout = setTimeout( function () {
                clearTimeout( Vesa_Woo.navigation._resizeTimeout );
                let isMobileSize = Vesa_Woo.filter.isScreen_Mobile();
                Vesa_Woo.filter.filtersDropDown( !isMobileSize );
                $( 'body' ).toggleClass( '.mobile-size', isMobileSize );
                if( isMobileSize ) {
                    Vesa_Woo.navigation._filterMobileWindow.append( Vesa_Woo.filter._filter.find( '.vesa-filters-group' ) );
                } else {
                    Vesa_Woo.filter._filter.find( '> .vesa-woo-filters' ).prepend( Vesa_Woo.navigation._filterMobileWindow.find( '.vesa-filters-group' ));
                    Vesa_Woo.filter._filter.find( '> .vesa-woo-filters' ).prepend( Vesa_Woo.navigation._filterMobileWindow.find( '.vesa-filter-type.mobile' ));
                }

                window.dispatchEvent( new Event( 'scroll' ) );

            }, 50 );

        },
    };

    // Sticky Navigation - Filter Bar
    // Mobile Filter Window
    Vesa_Woo.navigation = {
        _resizeTimeout: '',
        _filterTopOffset: 0,
        _filterSticky: '',
        _filterMobileWindow: '',
        _isSticky: false,
        domLoaded: function () {

            $( '.fixed-navigation' ).after( function () {
                return '<div class="filter-sticky-navigation"></div>' +
                    '<div class="filter-mobile-window"></div>';
            } );
            this._filterSticky = $('.filter-sticky-navigation');
            this._filterMobileWindow = $('.filter-mobile-window');

            $( window ).scroll( function () {
                let _filterBar = $( '.vesa-woo-filters-wrapper' );
                if( _filterBar.length > 0 ) {
                    Vesa_Woo.navigation._filterTopOffset = _filterBar.offset().top;

                    let wpAdminBar = $( '#wpadminbar' ).length > 0 ? 32 : 0,
                        currentSticky = $( this ).scrollTop() + ( 76 + wpAdminBar ) >= Vesa_Woo.navigation._filterTopOffset;

                    if( !Vesa_Woo.filter.isScreen_Mobile() ) {
                        if( currentSticky && !Vesa_Woo.navigation._isSticky ) {
                            Vesa_Woo.navigation._filterSticky.append( Vesa_Woo.filter._filter );
                            Vesa_Woo.navigation._isSticky = true;
                        } else if( !currentSticky && Vesa_Woo.navigation._isSticky ) {
                            Vesa_Woo.filter._filterWrapper.append( Vesa_Woo.filter._filter );
                            Vesa_Woo.navigation._isSticky = false;
                        }
                    } else {
                        Vesa_Woo.filter._filterWrapper.append( Vesa_Woo.filter._filter );
                        Vesa_Woo.navigation._isSticky = false;
                    }
                    Vesa_Woo.navigation._filterSticky.toggleClass( 'active-sticky', Vesa_Woo.navigation._isSticky );
                }
            } );

        },
    };
    document.addEventListener( "DOMContentLoaded", function ( event ) {
        if( document.readyState === 'interactive' ) {
            Vesa_Woo.filter.domLoaded();
            Vesa_Woo.navigation.domLoaded();
            $( window ).on( "resize", Vesa_Woo.filter.windowResize );
            window.dispatchEvent( new Event( 'resize' ) );
        }
    } );
}( jQuery ) );