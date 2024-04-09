<template>
    <table>
        <thead>
            <tr>
                <th class="text-center">DIENTE</th>
                <th class="text-center">SECCIÓN</th>
                <th>CONDICIÓN</th>
            </tr>
        </thead>
        <tbody>
            <template v-for="(item, key) in _dientes">
                <tr v-for="(cond, mapKey) in item.condiciones" :key="`C${key}${mapKey}`">
                    <td v-if="mapKey == 0" :rowspan="item.condiciones.length">{{ item.cuadrante }}{{ item.posicion }}
                    </td>
                    <td>{{ cond.seccion_nombre }}</td>
                    <td>{{ cond.text }}</td>
                </tr>
            </template>
        </tbody>
    </table>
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
                //unique condiciones by condicion_id
                // condiciones = condiciones.filter((cond, index, self) => {
                //     return index === self.findIndex((t) => t.condicion_id === cond.condicion_id);
                // });
                // console.log(condiciones);
                //sort by seccion_nombre
                condiciones.sort((a, b) => {
                    return a.seccion_nombre.localeCompare(b.seccion_nombre);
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
table {
    border-collapse: collapse;
    width: 100%;
}

th,
td {
    border: 1px solid #ddd;
    padding: 2px;
    text-align: left;
}

th {
    background-color: #f2f2f2;
    position: sticky;
    top: 0;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

tr:hover {
    background-color: #f2f2f2;
}

.text-center {
    text-align: center;
}

.matched {
    background-color: #90CAF9 !important;
}

tr.matched>td {
    background-color: #90CAF9 !important;
}

td {
    text-align: center;
}

td:last-child {
    text-align: left;
}
</style>
