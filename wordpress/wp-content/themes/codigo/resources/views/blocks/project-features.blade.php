<div id="{{ $features->id  }}"
    class="mb-3 {{ $block->classes }}"
    style="{{ $block->inlineStyle }}"
>
@php($featuresEmpty = true)
  <InnerBlocks template="{{ $block->template }}" />
  <p class="has-sm-font-size">
    @if ($features->location)
      @php($featuresEmpty = false)
      Location: {{ $location }}<br>
    @endif
    @if ($features->value)
      @php($featuresEmpty = false)
      Value: {{ $value }}<br>
    @endif
    @if ($features->rental)
      @php($featuresEmpty = false)
      Rental: {{ $rental }}<br>
    @endif
    @if ($features->timeline)
      @php($featuresEmpty = false)
      Timeline: {{ $timeline }}<br>
    @endif
    @if ($features->use)
      @php($featuresEmpty = false)
      Use: {{ $use }}<br>
    @endif
    @if ($features->units)
      @php($featuresEmpty = false)
      Units: {{ $units }}<br>
    @endif
    @if ($features->strategy)
      @php($featuresEmpty = false)
      Strategy: {{ $strategy }}<br>
    @endif
    @if ($features->residents)
      @php($featuresEmpty = false)
      Residents: {{ $residents }}<br>
    @endif
  </p>

  @if ($featuresEmpty)
    <p>{{ $block->preview ? 'Add an feature...' : 'No features found!' }}</p>
  @endif

</div>
