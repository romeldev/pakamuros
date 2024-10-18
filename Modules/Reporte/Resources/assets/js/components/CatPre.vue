<template>
    <v-dialog v-model="dialog" width="480" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>

            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text>
                <v-row class="mt-1">
                    <!-- PeriodoCalculo -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="month" clearable
                            label="Periodo de calculo"
                            v-model="form.PeriodoCalculo"
                            hide-details="auto"
                            :error="form.errors.has('PeriodoCalculo')"
                            :error-messages="form.errors.get('PeriodoCalculo')"
                        ></v-text-field>
                    </v-col>
                    <!-- FechaReporte -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="date" clearable
                            label="Fecha de reporte"
                            v-model="form.FechaReporte"
                            hide-details="auto"
                            :error="form.errors.has('FechaReporte')"
                            :error-messages="form.errors.get('FechaReporte')"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" :loading="loading" @click="onGenerate()">
                    <v-icon left>mdi-database</v-icon>
                    Generar DBF
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            tab: 0,
            icon: 'mdi-tag',
            title: 'CATÁLOGO DE PRECIOS',
            apiResource: '/reporte/catpre',
            dialog: false,
            loading: false,

            form: new Form({
                PeriodoCalculo: this.$moment().subtract(1, 'months').format('YYYY-MM'),
                FechaReporte: this.$moment().startOf('month').format('YYYY-MM-DD'),
            }),
        }
    },

    methods: {
        open(){
            this.form.clear()
            this.form.reset()
            this.dialog = true
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async onGenerate() {
            try {
                this.loading = true
                this.form.clear()

                const response  = await axios.post(this.apiResource, this.form.data(),{
                    responseType: 'blob'
                });

                const fileName = this.extractFilename(response);

                // Crear un enlace temporal para descargar el archivo
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', fileName);
                document.body.appendChild(link);
                link.click();
                // Eliminar el enlace temporal
                document.body.removeChild(link);
            } catch (error) {
                console.warn(error.message)
                this.$toast('error', 'Error al generar CatPre')
            } finally {
                this.loading = false
            }
        },

        extractFilename(response) {
            const parts = response.headers['content-disposition'].split(';').map(x => x.trim());
            let value = 'download.zip';
            for(let part of parts){
                if(part.indexOf('filename') !== -1){
                    value = part.split('=')[1];
                    break;
                }
            }
            return value;
        }
    }
}
</script>

<style>

</style>
