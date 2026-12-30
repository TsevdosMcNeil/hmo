{{--
    @name Footer
    @desc The sites footer rendered on each page.
--}}

<!-- /codigo/resources/views/sections/footer.blade.php -->
<footer id="footer">
    <div class="content-info @option('footer_layout_container')">
        @php(dynamic_sidebar('sidebar-footer'))
    </div>
</footer>

@php($customLogo = get_field('layout_custom_logo'))
@if($customLogo)
<script>
  const footerLogo = document.querySelector('.footer-logo img');
  footerLogo.src = '{{ $customLogo }}';
  footerLogo.style = 'width: auto; height: 80px;';
</script>
@endif
