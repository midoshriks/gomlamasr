<div class="share" style="margin-right: 15px">
    <span>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($url) }}" class="social-share-btn"
            target="_blank" data-toggle="tooltip" data-placement="top" title="@lang('theme.share_on', ['name' => 'facebook'])"><i
                class="fa fa-facebook"></i></a>

        <a href="https://x.com/intent/tweet?url={{ urlencode($url) }}" class="social-share-btn" target="_blank"
            data-toggle="tooltip" data-placement="top" title="@lang('theme.share_on', ['name' => 'twitter'])"><i class="fa fa-twitter"></i></a>

        <a href="whatsapp://send?text={{ rawurlencode($title . ' | ' . $url) }}" data-toggle="tooltip"
            data-placement="top" title="@lang('theme.share_on', ['name' => 'WhatsApp'])"><i class="fa fa-whatsapp"></i></a>

        @if (0)
            <a href="http://www.reddit.com/submit?{{ http_build_query([
                'url' => $url,
                'title' => $title,
            ]) }}"
                class="social-share-btn" target="_blank" data-toggle="tooltip" data-placement="top"
                title="@lang('theme.share_on', ['name' => 'reddit'])"><i class="fa fa-reddit-alien"></i></a>

            <a href="https://pinterest.com/pin/create/button/?{{ http_build_query([
                'url' => $url,
                'media' => $media,
                'description' => $title,
            ]) }}"
                class="social-share-btn" target="_blank" data-toggle="tooltip" data-placement="top"
                title="@lang('theme.share_on', ['name' => 'pinterest'])"><i class="fa fa-pinterest"></i></a>


            <a href="http://www.linkedin.com/shareArticle?{{ http_build_query([
                'url' => $url,
                'title' => $title,
                'mini' => true,
            ]) }}"
                class="social-share-btn" target="_blank" data-toggle="tooltip" data-placement="top"
                title="@lang('theme.share_on', ['name' => 'linkedin'])"><i class="fa fa-linkedin"></i></a>

            <a href="http://www.tumblr.com/share?{{ http_build_query([
                'u' => $url,
                't' => $title,
                'v' => 3,
            ]) }}"
                class="social-share-btn" target="_blank" data-toggle="tooltip" data-placement="top"
                title="@lang('theme.share_on', ['name' => 'tumblr'])"><i class="fa fa-tumblr"></i></a>

            <a href="http://vk.com/share.php?{{ http_build_query([
                'url' => $url,
                'title' => $title,
                'image' => $media,
                'noparse' => false,
            ]) }}"
                class="social-share-btn" target="_blank" data-toggle="tooltip" data-placement="top"
                title="@lang('theme.share_on', ['name' => 'vk'])"><i class="fa fa-vk"></i></a>

            <a href="http://www.digg.com/submit?{{ http_build_query([
                'url' => $url,
                'title' => $title,
            ]) }}"
                class="social-share-btn" target="_blank" data-toggle="tooltip" data-placement="top"
                title="@lang('theme.share_on', ['name' => 'digg'])"><i class="fa fa-digg"></i></a>

            <a href="http://www.viadeo.com/?{{ http_build_query([
                'url' => $url,
                'title' => $title,
                'image' => $media,
            ]) }}"
                class="social-share-btn" target="_blank" data-toggle="tooltip" data-placement="top"
                title="@lang('theme.share_on', ['name' => 'viadeo'])"><i class="fa fa-viadeo"></i></a>
            <a href="mailto:?subject={{ $title }}&amp;body={{ $url }}" data-toggle="tooltip"
                data-placement="top" title="@lang('theme.share_on', ['name' => 'email'])"><i class="fa fa-envelope-o"></i></a>
        @endif


    </span>
    <div class="addthis_native_toolbox"></div>

</div>


@push('scripts')
    <script>
        var popupSize = {
            width: 780,
            height: 550
        };
        $(document).on('click', '.social-share-btn', function(e) {
            event.preventDefault();
            var verticalPos = Math.floor(($(window).width() - popupSize.width) / 2),
                horisontalPos = Math.floor(($(window).height() - popupSize.height) / 2);

            var popup = window.open($(this).prop('href'), 'social',
                'width=' + popupSize.width + ',height=' + popupSize.height +
                ',left=' + verticalPos + ',top=' + horisontalPos +
                ',location=0,menubar=0,toolbar=0,status=0,scrollbars=1,resizable=1');

            if (popup) {
                popup.focus();
                e.preventDefault();
            }
        });
    </script>
@endpush
