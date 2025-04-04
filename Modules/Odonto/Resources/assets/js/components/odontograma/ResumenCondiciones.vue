<template>
    <div style="overflow-x: auto;">
        <table width="100%" class="table table-sm" style="min-width: 300px; border: none;">
            <thead>
                <tr>
                    <th class="text-center">DIENTE</th>
                    <th class="text-center">SECCIÓN</th>
                    <th class="text-center">CONDICIÓN</th>
                </tr>
            </thead>
            <tbody>
                <template v-for="(item, key) in _dientes">
                    <tr v-for="(cond, mapKey) in item.condiciones" :key="`C${key}${mapKey}`">
                        <td style="border: solid 1px #115884" v-if="mapKey == 0" :rowspan="item.condiciones.length">{{ item.cuadrante }}{{ item.posicion }}
                        </td>
                        <td style="border: solid 1px #115884">{{ cond.seccion_nombre }}</td>
                        <td style="border: solid 1px #115884">{{ cond.text }}</td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</template>

<script>
export default {
    props: {
        dientes: { type: Array },
    },
    computed: {
        _dientes() {
            return this.dientes.map((diente) => {
                let condiciones = Array.from(diente.condiciones).map((value) => {
                    return value[1];
                });
                condiciones.sort((a, b) => {
                    return a.seccion_nombre?.localeCompare(b.seccion_nombre);
                });
                return {
                    cuadrante: diente.cuadrante,
                    posicion: diente.posicion,
                    text: `${diente.cuadrante}${diente.posicion}`,
                    condiciones: condiciones,
                };
            }).sort((a, b) => {
                return a.text.localeCompare(b.text);
            });
        },
    }
}
</script>
<style scoped>
/* table {
    border-collapse: collapse;
    width: 100%;
} */

/* th, */
/* td {
    border: 1px solid #115884;
    padding: 2px;
    text-align: left;
} */

th {
    background-color: #115884;
    position: sticky;
    top: 0;
    color: white;
}

/* tr:nth-child(even) {
    background-color: #f2f2f2;
} */

tr:hover {
    background-color: #f2f2f2;
}

.text-center {
    text-align: center;
}

td {
    text-align: center;
}

td:last-child {
    text-align: left;
}
</style>
