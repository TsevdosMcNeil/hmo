/** @type {import('tailwindcss').Config} config */

//--------------------------------------------------------------------------
// Tailwind site configuration
//--------------------------------------------------------------------------
//
// Use this file to completely define the current sites design system by
// adding and extending to Tailwinds default utility classes.
//

const defaultTheme = require('tailwindcss/defaultTheme')
const plugin = require('tailwindcss/plugin')
const colors = require('tailwindcss/colors')

module.exports = {
  content: ['./index.php', './app/**/*.php', './resources/**/*.{php,vue,js}'],
  presets: [require('tailwindcss/defaultConfig')],
  theme: {
    // Here we define the default colors available. If you want to include
    // all default Tailwind colors you should extend the colors instead.
    colors: {
      beige:          '#F1EAE4',
      black:          '#000',
      blue:           '#56B7E6', //#2A7DE1,
      gray:           '#DCDCDC',
      green:          '#00AF3F',
      honeydew:       '#EBF7EC',
      lightgray:      '#D9D3CD',
      lightpink:      '#F5C2CB', //' with 30 opacity == #fcecef',
      lightsteelblue: '#D1DFEA',
      mediumseagreen: '#6FD6A7',
      moccasin:       '#FEF5E8',
      orange:         '#FF6B00',
      pastelblue:     '#ABDBF3',
      pink:           '#F97FB5', //#F97
      shipgrey:       '#4A4A4A', //#575756
      silver:         '#A9A4A0', //#C2C2C2',
      smokegray:	    '#808285',
      white:          '#FFF',
      yellow:         '#FFB71B',
      blackoverlay:   '#0000007F',

      // Neutrals: neutral colors, with a default fallback if you don't need shades. Always set a DEFAULT when you use shades.
      /*
      neutral: {
          DEFAULT: colors.black,
          ...colors.slate
      },
      */
      neutral: {
        DEFAULT: colors.black
      },
      // Primary: primary brand color with a default fallback if you don't need shades. Always set a DEFAULT when you use shades.
      primary: {
        DEFAULT: colors.black
      },
    },
    extend: {
      borderRadius: {
        DEFAULT: '10px',
      },
      screens: {
        //'md': '768px',
        //'lg': '1024px',
        //'xl': '1280px',
        '2xl': '1300px', // original '1536px',
        '3xl': '1700px', // custom,
      },
      zIndex: {
        '1': '1',
        '60': '60',
        '70': '70',
        '80': '80',
        '90': '90',
        '100': '100',
      },
      padding: {
        '18': '4.5rem',
      },
      // Set default transition durations and easing when using the transition utilities.
      transitionDuration: {
        DEFAULT: '300ms',
      },
      transitionTimingFunction: {
        DEFAULT: 'cubic-bezier(0.4, 0, 0.2, 1)',
      },
      animation: {
        appearsin: 'appearsIn 1.2s ease forwards',
        appearsout: 'appearsOut 0.6s ease forwards',
        floatingtopleft: 'floatingTopLeft 11s ease-in-out infinite',
        floatingtopright: 'floatingTopRight 12s ease-in-out infinite',
        floatingbottomleft: 'floatingBottomLeft 13s ease-in-out infinite',
        floatingbottomright: 'floatingBottomRight 14s ease-in-out infinite',
        moveheaderout: 'moveHeaderOut 0.75s ease forwards',
        moveheaderin: 'moveHeaderIn 0.5s ease forwards',
        appearsbigmenu: 'appearsBigMenu 0.6s ease forwards',
      },
      aspectRatio: {
        '3/4': '3 / 4',
      }
    },
    // that is actual animation
    keyframes: theme => ({
      appearsIn: {
        '0%': {
          opacity: 0,
          transform: 'translateY(40px)',
        },
        '100%': {
          opacity: 1,
          transform: 'translateY(0)',
        },
      },
      appearsOut: {
        '0%': {
          opacity: 1,
          transform: 'translateY(0)',
        },
        '100%': {
          opacity: 0,
          transform: 'translateY(40px)',
        },
      },
      floatingTopLeft: {
        '0%': {
          transform: 'translate(0, 0)',
        },
        '25%': {
          transform: 'translate(-30px, -30px)',
        },
        '50%': {
          transform: 'translate(-45px, -5px)',
        },
        '75%': {
          transform: 'translate(-20px, -10px)',
        },
        '100%': {
          transform: 'translate(0, 0)',
        },

      },
      floatingTopRight: {
        '0%': {
          transform: 'translate(0, 0)',
        },
        '25%': {
          transform: 'translate(40px, 20px)',
        },
        '50%': {
          transform: 'translate(15px, -5px)',
        },
        '75%': {
          transform: 'translate(30px, 10px)',
        },
        '100%': {
          transform: 'translate(0, 0)',
        },
      },
      floatingBottomLeft: {
        '0%': {
          transform: 'translate(0, 0)',
        },
        '25%': {
          transform: 'translate(-10px, 40px)',
        },
        '50%': {
          transform: 'translate(15px, 15px)',
        },
        '75%': {
          transform: 'translate(-40px, 25px)',
        },
        '100%': {
          transform: 'translate(0, 0)',
        },

      },
      floatingBottomRight: {
        '0%': {
          transform: 'translate(0, 0)',
        },
        '25%': {
          transform: 'translate(40px, -20px)',
        },
        '50%': {
          transform: 'translate(15px, 15px)',
        },
        '75%': {
          transform: 'translate(30px, -10px)',
        },
        '100%': {
          transform: 'translate(0, 0)',
        },
      },
      moveHeaderOut: {
        '0%': {
            //display: 'block',
            //zIndex: '1000',
        },
       '90%':  {
            transform: 'translateY(-100%)',
        },
        '100%':  {
            //display: 'none',
            //zIndex: '-10'
            position: 'absolute',
        }
      },
      moveHeaderIn: {
        '0%': {
            //display: 'block',
            //zIndex: '1000',
            position: 'fixed',
            transform: 'translateY(-100%)',
        },
        '100%':  {
            transform: 'translateY(0)',

        },
      },
      appearsBigMenu: {
        '0%': {
          opacity: 0,
        },
        '100%': {
          opacity: 1,
        },
      },
    }),
    // Remove the font families you don't want to use.
    fontFamily: {
      mono: [],
      sans: [
        'Aeonik',
        ...defaultTheme.fontFamily.sans,
      ],
      serif: [],
    },
    // The font weights available for this site.
    fontWeight: {
      // hairline: 100,
      // thin: 200,
      light: 300,
      normal: 400,
      // medium: 500,
      // semibold: 600,
      bold: 700,
      // extrabold: 800,
      // black: 900,
    },
    fontSize: { //text-6xl
      sm: '0.8rem', // 16px
      xs: '0.9rem', // 18px
      base: '1rem', // 20px
      xl: '1.25rem', // 25px
      '2xl': '1.4rem', // 28px  original:1.5rem
      '3xl': '1.875rem', // 37.5px
      '4xl': '2.25rem', // 45px
      '5xl': '3.25rem', // 65px
      '6xl': '3.75rem', // 75px
      '7xl': '4.5rem', // 90px
      '8xl': '6rem', // 120px
      '9xl': '8rem', // 160 px
    },
    letterSpacing: { //tracking
      //tightest: '-.075em',
      //tighter: '-.05em',
      tight: '-.025em',
      normal: '0',
      //wide: '.025em',
      //wider: '.05em',
      //widest: '.1em',
      //widest: '.25em',
    },
    lineHeight: { //leading
      none: '1',
      tight: '1.16',
      snug: '1.375',
      '5xl': '1.077',
    }
    ,boxShadow: {//shadow-border
      'border': '0px 0px 0px 3px rgba(0,0,0,1)',
    }
  },
  plugins: [
    plugin(function ({ addBase, theme }) {
      addBase({
        ':root': {
          // Fluid typography from 1 rem to 1.2 rem with fallback to 20px.
          fontSize: '20px',
          letterSpacing: '-0.2px',
          lineHeight: '1.2',
          fontWeight: '450',

          // Safari resize fix.
          minHeight: '0vw',
        },
        // Default color transition on links unless user prefers reduced motion.
        '@media (prefers-reduced-motion: no-preference)': {
          'a': {
            transition: 'color .3s ease-in-out',
          },
        },
        'html': {
          color: theme('colors.neutral.DEFAULT'),
          //--------------------------------------------------------------------------
          // Set sans, serif or mono stack with optional custom font as default.
          //--------------------------------------------------------------------------
          // fontFamily: theme('fontFamily.mono'),
          fontFamily: theme('fontFamily.sans'),
          // fontFamily: theme('fontFamily.serif'),
        },
        'mark': {
          backgroundColor: theme('colors.primary.DEFAULT'),
          color: theme('colors.white')
        },
      })
    }),

    // Custom components for this particular site.
    plugin(function ({ addComponents, theme }) {
      const components = {
        '.fluid-container, .container': {
          width: '100%',
          maxWidth: '100%',
          marginLeft: 'auto',
          marginRight: 'auto',
          // Use safe-area-inset together with default padding for Apple devices with a notch.
          paddingLeft: `calc(env(safe-area-inset-left, 0rem) + ${theme('padding.5')})`,
          paddingRight: `calc(env(safe-area-inset-right, 0rem) + ${theme('padding.5')})`,
        },
        '@media screen(sm)': {
          '.container': {
            maxWidth: theme('screens.sm'),
          },
        },
        '@media screen(md)': {
          '.container': {
            maxWidth: theme('screens.md'),
          },
        },
        '@media screen(lg)': {
          // Larger horizontal padding on larger screens.
          '.fluid-container , .container': {
            // Use safe-area-inset together with default padding for Apple devices with a notch.
            paddingLeft: `calc(env(safe-area-inset-left, 0rem) + ${theme('padding.10')})`,
            paddingRight: `calc(env(safe-area-inset-right, 0rem) + ${theme('padding.10')})`,
          },
          '.container': {
            maxWidth: theme('screens.lg'),
          },
        },
        '@media screen(xl)': {
          '.container': {
            maxWidth: theme('screens.xl'),
          },
        },
        '@media screen(2xl)': {
          '.container': {
            maxWidth: theme('screens.2xl'),
          },
        },
        '.main': {
          paddingTop: 0,
          paddingBottom: 0,
          rowGap: 0,
        },
      }
      addComponents(components)
    }),

    // Custom utilities for this particular site.
    plugin(function ({ addUtilities, theme, variants }) {
      const newUtilities = {
      }
      addUtilities(newUtilities)
    }),
    // Custom variants for this particular site.
    plugin(function ({ addVariant }) {
      // Instead of hard-coded px use sm, md, lg breakpoints value from config.
      addVariant('mobile-only', "@media screen and (max-width: calc(theme('screens.sm') - 1px) ) ");
      addVariant('tablet-only', "@media screen and (min-width: theme('screens.sm')) and (max-width: calc(theme('screens.lg') - 1px) )");
      addVariant('mbtb-only', "@media screen and (max-width: calc(theme('screens.lg') - 1px) )");
    }),
  ]
}
