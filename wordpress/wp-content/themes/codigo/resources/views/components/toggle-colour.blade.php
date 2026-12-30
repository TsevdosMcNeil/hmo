{{--
    @name Toggle Colour
    @desc The component for changing the style of single guide post
--}}

<!-- /codigo/resources/views/components/toggle-colour.blade.php -->
<div id="toggleColour"
  class="p-sidebar__togglecolour
  my-5
  flex flex-wrap
  gap-3
">
  <span class="p-1.5
    bg-lightgray
      rounded
      text-bold
  ">
    <span class="inline-block">Background Colour</span>
    <a class="no-underline
      rounded
      inline-block
      ml-[3px]
      w-[15px] h-[15px]
      bg-white
      border-black"
        data-blogmode = "light-mode"
        href="#"
    ></a>
    <a class="no-underline
      rounded
      inline-block
      ml-[3px]
      w-[15px] h-[15px]
      bg-smokegray
      border
      border-black"
        data-blogmode = "dark-mode"
        href="#"
    ></a>
  </span>
</div>
<!-- End /codigo/resources/views/components/toggle-colour.blade.php -->
