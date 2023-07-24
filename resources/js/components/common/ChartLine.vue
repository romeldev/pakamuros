<template>
    <svg viewBox="0 0 1000 500">
        <rect width="1000" height="500" fill="#f5f6f7" />
        <!--X axis-->
        <line x1="20" y1="20" x2="20" y2="480" stroke="#8b8888" stroke-width="2" />
        <!--Y axis-->
        <line x1="20" y1="480" x2="980" y2="480" stroke="#8b8888" stroke-width="2" />
        <!--X axis labels-->
        <text x="20" y="495" font-size="20" fill="#8b8888">0</text>
        <text x="480" y="495" font-size="20" fill="#8b8888">500</text>
        <text x="960" y="495" font-size="20" fill="#8b8888">1000</text>
        <!--Y axis labels-->
        <text x="0" y="480" font-size="20" fill="#8b8888">0</text>
        <text x="0" y="240" font-size="20" fill="#8b8888">250</text>
        <text x="0" y="20" font-size="20" fill="#8b8888">500</text>
        <!--X axis grid-->
        <line x1="20" y1="20" x2="980" y2="20" stroke="#8b8888" stroke-width="0.5" />
        <line x1="20" y1="100" x2="980" y2="100" stroke="#8b8888" stroke-width="0.5" />
        <line x1="20" y1="180" x2="980" y2="180" stroke="#8b8888" stroke-width="0.5" />
        <line x1="20" y1="260" x2="980" y2="260" stroke="#8b8888" stroke-width="0.5" />
        <line x1="20" y1="340" x2="980" y2="340" stroke="#8b8888" stroke-width="0.5" />
        <line x1="20" y1="420" x2="980" y2="420" stroke="#8b8888" stroke-width="0.5" />
        <!--Y axis grid-->
        <line x1="20" y1="20" x2="20" y2="480" stroke="#8b8888" stroke-width="0.5" />
        <line x1="180" y1="20" x2="180" y2="480" stroke="#8b8888" stroke-width="0.5" />
        <line x1="340" y1="20" x2="340" y2="480" stroke="#8b8888" stroke-width="0.5" />
        <line x1="500" y1="20" x2="500" y2="480" stroke="#8b8888" stroke-width="0.5" />
        <line x1="660" y1="20" x2="660" y2="480" stroke="#8b8888" stroke-width="0.5" />
        <line x1="820" y1="20" x2="820" y2="480" stroke="#8b8888" stroke-width="0.5" />
        <!--FIRST LINE WITH RANDOM VALUES-->
        <polyline points="180,300 340,240 500,320 660,260 820,380" fill="none" stroke="#e67e22" stroke-width="2" />
        <!--SECOND LINE WITH RANDOM VALUES-->
        <polyline points="180,100 340,80 500,120 660,90 820,150" fill="none" stroke="#3498db" stroke-width="2" />
        <!--THIRD LINE WITH RANDOM VALUES-->
        <polyline points="180,430 340,390 500,480 660,410 820,440" fill="none" stroke="#2ecc71" stroke-width="2" />
        <!--FOURTH LINE WITH RANDOM VALUES-->
        <polyline points="180,50 340,70 500,30 660,90 820,80" fill="none" stroke="#9b59b6" stroke-width="2" />
        <!--FIFTH LINE WITH RANDOM VALUES-->
        <polyline v-for="(dataset, index) in svgData" :key="index" :points="dataset.points" :stroke="dataset.color"
            stroke-width="2" />
        <polyline points="180,200 340,220 500,180 660,190 820,230" fill="none" stroke="#e74c3c" stroke-width="2" />

    </svg>
</template>

<script>
export default {
    props: {
        width: {
            type: Number,
            default: 1000
        },
        height: {
            type: Number,
            default: 500
        }
    },
    data: () => ({
        datasets: [
            {
                data: {
                    January: 10,
                    January: 15,
                    January: 30,
                    January: 40,
                    January: 5,
                    February: 20
                }
            },
            {
                data: {
                    January: 10,
                    January: 15,
                    January: 30,
                    January: 40,
                    January: 5,
                    February: 20
                }
            },
        ]
    }),
    computed: {
        svgData() {
            return this.datasets.map((dataset, index) => {
                let points = []
                let labels = Object.keys(dataset.data)
                let values = Object.values(dataset.data)
                let step = this.width / (labels.length - 1)
                let max = Math.max(...values)
                let min = Math.min(...values)
                let range = max - min
                let x = 0
                let y = 0
                let point = ''
                for (let i = 0; i < labels.length; i++) {
                    x = i * step
                    y = this.height - (values[i] - min) / range * this.height
                    point = `${x},${y}`
                    points.push(point)
                }
                return {
                    points: points.join(' '),
                    color: dataset.color || '#000',
                    label: dataset.label || `Dataset ${index + 1}`
                }
            })
        }
    }
}
</script>

<style></style>
