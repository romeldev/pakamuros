var bx = -83.3;



const wCell = 11.7;
const hScale = 22.5;



const dataTemp = fakeData([35, 41])
const dataFc = fakeData([40, 160])
const dataFr = fakeData([10, 70])


const circles = {
    temp: {
        x: 57,
        y: 118,
        radio: 8,
        color: 'blue',

        min: 35,
        max: 41,
    },
    fc: {
        x: 101,
        y: 253,
        radio: 8,
        color: 'red',
        min: 40,
        max: 160,
    },
    fr: {
        x: 57,
        y: 275,
        radio: 8,
        color: 'green',
        min: 10,
        max: 70,
    },
}

window.onload = function() {

    var hoja = document.getElementsByClassName('a4')[0];




    var svg = creaSvg();


    Object.keys(circles).forEach((key) => {
        var circle = createCircle(
            circles[key].x,
            circles[key].y,
            circles[key].radio,
            circles[key].color
        );
        svg.appendChild(circle);
    });

    // var cell = createRectangule(131.25, 0, 10, 10, 'black');
    var cell = createRectangule(131, 0, 11.7, 4.5, 'red');
    svg.appendChild(cell);

    var polylineTmp = createPolyline(dataTemp, circles.temp.color, circles.temp.min, 47.8, 139.3, 1);
    svg.appendChild(polylineTmp);

    var polylineFc = createPolyline(dataFc, circles.fc.color, circles.fc.min, 47.8, 296.6, 10);
    svg.appendChild(polylineFc);

    var polylineFr = createPolyline(dataFr, circles.fr.color, circles.fr.min, 47.8, 296.6, 10);
    svg.appendChild(polylineFr);



    hoja.appendChild(svg);


}

function fakeData(rangeY) {
    let data = [];
    for (let i = 0; i < 21; i++) {
        data.push({
            x: i + getRandomNumber(0.1, 0.9),
            y: getRandomNumber(rangeY[0], rangeY[1]),
        });
    }
    return data;
}


function createPolyline(data=[], color = 'black', minValue, x0, y0, peso) {
    var polyline = document.createElementNS("http://www.w3.org/2000/svg", "polyline");

    var puntos = []

    for (let i = 0; i < data.length; i++) {
        const point = data[i];
        const unitY = (point.y - minValue)/peso;
        const posX = x0 + (wCell * point.x);
        const posY = y0 - (hScale * unitY);
        puntos.push(`${posX},${posY}`);
    }

    var points = puntos.join(' ')
    polyline.setAttribute('points', points.trim()); // Establecer el atributo 'points' con los puntos de la polilínea
    polyline.setAttribute('stroke', color);
    polyline.setAttribute('stroke-width', '0.6');
    polyline.setAttribute('fill', 'none');

    return polyline;

}
// function createLine(data=[], color = 'black') {
//     var line = document.createElementNS("http://www.w3.org/2000/svg", "polyline");
//     const x0 = 47.8;
//     const y0 = 139.3;
//     // const x0 = 47.8;
//     // const y0 = 296.7;
//     for( let i = 0; i < data.length; i++) {
//         const point = data[i];
//         const posX = x0 + (wCell * point.x);
//         const unitX = point.y - circles.temp.min;
//         console.log({y0, unitX, hScale})
//         const posY = y0 - (hScale * unitX);
//         const xl = `x${i+1}`;
//         const yl = `y${i+1}`;
//         line.setAttribute(xl, posX);
//         line.setAttribute(yl, posY);
//     }



//     // line.setAttribute('x1', x0);
//     // line.setAttribute('y1', 296.7);
//     // line.setAttribute('x2', x0);
//     // line.setAttribute('y2', 273.9);
//     line.setAttribute('stroke', color);
//     line.setAttribute('stroke-width', '0.5');
//     return line;

// }

function createCircle(x, y, r, color = 'none') {
    const posX = bx + x;
    var circle = document.createElementNS("http://www.w3.org/2000/svg", "circle");
    circle.setAttribute('cx', posX);
    circle.setAttribute('cy', y);
    circle.setAttribute('r', r);
    circle.setAttribute('stroke', color);
    circle.setAttribute('stroke-width', '1');
    circle.setAttribute('fill', 'none');
    return circle;
}

function createRectangule(x, y, width, height, color = 'none') {
    var rect = document.createElementNS("http://www.w3.org/2000/svg", "rect");
    const posX = bx + x;
    rect.setAttribute('x', posX);
    rect.setAttribute('y', y);
    rect.setAttribute('width', width);
    rect.setAttribute('height', height);
    rect.setAttribute('stroke', color);
    rect.setAttribute('stroke-width', '0.5');
    rect.setAttribute('fill', 'none');
    return rect;
}

function creaSvg() {
    var svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
    svg.setAttribute('width', '210mm');
    svg.setAttribute('height', '297mm');
    svg.setAttribute('viewBox', '0 0 210 297');
    svg.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
    svg.setAttribute('version', '1.1');
    svg.setAttribute('xmlns:xlink', 'http://www.w3.org/1999/xlink');
    svg.setAttribute('xml:space', 'preserve');
    svg.setAttribute('style', 'background-color: white');
    // rect.setAttribute('fill', 'none');


    // position: absolute;
    // top: 0;
    // left: 0;
    // width: 100px;
    // height: 100%;
    // background-color: rgba(113, 108, 176, 0.5);
    // display: flex;
    // justify-content: center;
    // align-items: center;
    svg.style.position = 'absolute';
    svg.style.top = '291px';
    svg.style.left = '0';
    svg.style.width = '100%';
    svg.style.height = '625px';
    svg.style.backgroundColor = 'rgba(113, 108, 176, 0.5)';
    // svg.style.display = 'flex';
    // svg.style.justifyContent = 'center';
    // svg.style.alignItems = 'center';
    

    return svg;
}



function getRandomDecimal() {
    // Genera un número aleatorio entre 0 (inclusive) y 1 (exclusivo)
    var randomNumber = Math.random();
    
    // Escala el número aleatorio al rango deseado (0.9 - 0.1 = 0.8)
    var scaledNumber = randomNumber * 0.8;

    // Desplaza el número escalado al comienzo del rango (0.1)
    var shiftedNumber = scaledNumber + 0.1;

    return shiftedNumber;
}



function getRandomNumber(min, max) {
    // Genera un número aleatorio entre min (inclusive) y max (exclusivo)
    return Math.random() * (max - min) + min;
}