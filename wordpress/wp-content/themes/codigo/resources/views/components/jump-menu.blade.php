{{--
    @name Jump Menu
    @desc The jump menu for single guide post
--}}

<!-- /codigo/resources/views/components/jump-menu.blade.php -->

@php($sidebar_menu = get_field('sidebar_menu'))

<div id="guideJumpMenu"
  class="mb-5 {{ $sidebar_menu}}"
>
  @if ($sidebar_menu == 'wysiwyg')
    @field('sidebar_menu_wysiwyg')
  @endif
  @if ($sidebar_menu == 'repeater')
    @php($sidebar_repeater_links = get_field('sidebar_menu_repeater'))
    @if (is_array($sidebar_repeater_links))
      <ul>
      @foreach ($sidebar_repeater_links as $key => $link)
        <li><a href="#{{ $link['anchor_link'] }}">{{ $link['title'] }}</a>
        @if ($link['is_submenu'] && is_array($link['menu_child']))
        <ul>
          @foreach ($link['menu_child'] as $child)
            <li><a href="#{{ $child['anchor_link'] }}">{{ $child['title'] }}</a></li>
          @endforeach
        </ul>
        @endif
        </li>
      @endforeach
      </ul>
    @endif
  @endif
</div>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const acronyms = [
    // Architecture & Construction
    "BIM",  // Building Information Modeling
    "CAD",  // Computer-Aided Design
    "RIBA", // Royal Institute of British Architects
    "AIA",  // American Institute of Architects
    "LEED", // Leadership in Energy and Environmental Design
    "MEP",  // Mechanical, Electrical, and Plumbing
    "HVAC", // Heating, Ventilation, and Air Conditioning
    "CMU",  // Concrete Masonry Unit
    "GFA",  // Gross Floor Area
    "NIA",  // Net Internal Area
    "FAR",  // Floor Area Ratio
    "ZHA",  // Zaha Hadid Architects
    "LCA",  // Life Cycle Assessment
    "CIBSE", // Chartered Institution of Building Services Engineers
    "BRE",  // Building Research Establishment
    "BREEAM", // Building Research Establishment Environmental Assessment Method
    "PPP",  // Public-Private Partnership
    "RAM",  // Risk Assessment and Method Statement
    "PPG",  // Planning Policy Guidance
    "LPA",  // Local Planning Authority
    "NPPF", // National Planning Policy Framework
    "RFQ",  // Request for Qualifications
    "RFP",  // Request for Proposal
    "DPC",  // Damp Proof Course
    "SAP",  // Standard Assessment Procedure
    "IBC",  // International Building Code
    "CIL",  // Community Infrastructure Levy
    "UDO",  // Unified Development Ordinance
    "EIFS", // Exterior Insulation and Finish System
    "GMP",  // Guaranteed Maximum Price
    "WWR",  // Window-to-Wall Ratio
    "PM",   // Project Manager
    "QS",   // Quantity Surveyor
    "UAV",  // Unmanned Aerial Vehicle (used in site surveys)
    "GIS",  // Geographic Information System
    "PPA",  // Planning Performance Agreement
    "SPD",  // Supplementary Planning Document
    "BSF",  // Building Schools for the Future
    "PDR",  // Permitted Development Rights
    "HSE",  // Health and Safety Executive
    "O&M",  // Operation and Maintenance
    "RICS", // Royal Institution of Chartered Surveyors
    "HMO",  // House in Multiple Occupation
    "HMOS",
    "HMOs",
    "HMOS?",
    "BTL", //Buy-to-Let properties
    "BTLS",
    "BTLs",

    // Financial Acronyms
    "VAT",  // Value Added Tax
    "ROI",  // Return on Investment
    "IRR",  // Internal Rate of Return
    "APR",  // Annual Percentage Rate
    "CAGR", // Compound Annual Growth Rate
    "EBITDA", // Earnings Before Interest, Taxes, Depreciation, and Amortization
    "P&L",  // Profit and Loss
    "NPV",  // Net Present Value
    "CAPEX", // Capital Expenditure
    "OPEX",  // Operational Expenditure
    "FDI",  // Foreign Direct Investment
    "IPO",  // Initial Public Offering
    "CPI",  // Consumer Price Index
    "GDP",  // Gross Domestic Product
    "PPP",  // Purchasing Power Parity
    "FX",   // Foreign Exchange
    "KPI",  // Key Performance Indicator
    "EPS",  // Earnings Per Share
    "DPS",  // Dividends Per Share
    "LTV",  // Loan-To-Value Ratio
    "M&A",  // Mergers and Acquisitions

    // Country Codes & Geography
    "UK",  // United Kingdom
    "USA", // United States of America
    "EU",  // European Union
    "UAE", // United Arab Emirates
    "US",  // United States
];



      function toSentenceCaseWithAcronyms(text) {
          return text
              .split(" ")
              .map((word, index) => {
                  if (acronyms.includes(word.toUpperCase())) {
                      return word.toUpperCase(); // Preserve acronyms
                  }
                  return index === 0
                      ? word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()
                      : word.toLowerCase();
              })
              .join(" ");
      }

      let links = document.querySelectorAll("#guideJumpMenu.wysiwyg a"); // Select all <a> tags inside #guideJumpMenu

      links.forEach(link => {
          link.textContent = toSentenceCaseWithAcronyms(link.textContent.trim());
      });
  });
</script>






<!-- End /codigo/resources/views/components/jump-menu.blade.php -->
