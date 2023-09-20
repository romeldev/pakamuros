<template>
    <div>

        <v-card outlined width="500" class="mx-auto">
            <v-card-title>
                
            </v-card-title>
            <v-card-text>

                <v-row>
                    <v-col cols="12">
                        <v-select
                            v-model="url"
                            :items="reports"
                            item-text="text"
                            item-value="value"
                            label="Reporte"
                            outlined
                            dense
                        ></v-select>
                    </v-col>
                    <v-col cols="12">
                        <PDFViewer :url="url"></PDFViewer>
                    </v-col>
                </v-row>

            </v-card-text>
        </v-card>

    </div>
</template>

<script>
export default {
    data() {
        return {
            url: null,
            reports: [
                { text: 'Receta', value: 'http://prueba01.hjaen.local/common/receta-farms/80548/prescripcion' },
                { text: 'Apoyo DX', value: 'http://prueba01.hjaen.local/common/receta-servs/80549/ticket' },
                { text: 'Orden Terapia', value: 'http://prueba01.hjaen.local/rehabilitacion/ordenes-terapias/11042/hoja-medico' },
                { text: 'Interconsulta', value: 'http://prueba01.hjaen.local/common/interconsultas/8/ticket' },
            ]
        }
    },
}
</script>

<style>

</style>
