/* -----------------------------------------------
/* How to use? : Check the GitHub README
/* ----------------------------------------------- */

/* To load a config file (particles.json) you need to host this demo (MAMP/WAMP/local)... */
/*
particlesJS.load('particles-js', 'particles.json', function() {
  console.log('particles.js loaded - callback');
});
*/

/* Otherwise just put the config content (json): */

particlesJS('particles-js',
  
  {
    "particles": {
      "number": {
        "value": 80,
        "density": {
          "enable": true,
          // "value_area": 800
          "value_area": 900

        }
      },
      "color": {
        // "value": "#ffffff"
        // "value": "#6E7B8B" // color
       "value": "#fff"
      },
      "shape": {
       "type": "polygon",
       //"type": ['circle', 'triangle', 'polygon', 'star'],
       //"type": "image",
       "polugon" :{
        "nb_sides" : 5 

       },
        "stroke": {
          // "width": 1,
          "width": 2,
          "color": "#B0E2FF",
        },
        "polygon": {
          "nb_sides": 5
        },
        "image": {
          //"src": "img/github.svg",
          "src": "/img/PAKA1.png",
          "width": 100,
          "height": 100
        }
      },
      "opacity": {
        "value": 0.3,
        "random": false,
        "anim": {
          "enable": false,
          "speed": 1,
          "opacity_min": 0.1,
          "sync": false
        }
      },
      "size": {
        "value": 3, //tamaño de las burbujas  11
        "random": true,
        "anim": {
          "enable": false,
          "speed": 80,
          "size_min": 0.1,
          "sync": false
        }
      },
      "line_linked": {
        "enable": true,
        // "distance": 150,
        "distance": 190,
      //  "color": "#B0E2FF",//color de las lineas
        "color": "#fff",//color de las lineas
        "opacity": 0.5,
        // "width": 1
        "width": 1
      },
      "move": {
        "enable": true,
        // "speed": 6,
        "speed": 4,
        "direction": "none",
        "random": false,
        "straight": false,
        "out_mode": "out",
        "bounce": false,
        "attract": {
          "enable": false,
          "rotateX": 600,
          "rotateY": 1200
        }
      }
    },
    "interactivity": {
      "detect_on": "canvas",
      "events": {
        "onhover": {
          "enable": false,
          "mode": "grab"
        },
        "onclick": {
          "enable": true,
          "mode": "push"
        },
        "resize": true
      },
      "modes": {
        "grab": {
          "distance": 800,
          "line_linked": {
            "opacity": 0.8
          }
        },
        "bubble": {
          "distance": 800,
          "size": 80,
          "duration": 2,
          "opacity": 8,
          "speed": 3
        },
        "repulse": {
          "distance": 400
        },
        "push": {
          "particles_nb": 4
        },
        "remove": {
          "particles_nb": 2
        }
      }
    },
    "retina_detect": true,
    "config_demo": {
      "hide_card": false,
      "background_color": "#b61924",
      "background_image": "",
      "background_position": "50% 50%",
      "background_repeat": "no-repeat",
      "background_size": "cover"
    }
  }

);