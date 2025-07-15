<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon :size="20" left>{{icon}}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined
                        label="Peso"
                        v-model="form.Peso"
                        hide-details="auto"
                        :error="form.errors.has('Peso')"
                        :error-messages="form.errors.get('Peso')"
                        :readonly="readMode"
                    ></v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined
                        label="Talla"
                        v-model="form.Talla"
                        hide-details="auto"
                        :error="form.errors.has('Talla')"
                        :error-messages="form.errors.get('Talla')"
                        :readonly="readMode"
                    ></v-text-field>
                </v-col>
                <v-col cols="6" sm="4" md="2">
                    <v-text-field dense outlined
                        label="Hemoglobina"
                        v-model="form.Hb"
                        hide-details="auto"
                        :error="form.errors.has('Hb')"
                        :error-messages="form.errors.get('Hb')"
                        :readonly="readMode"
                    ></v-text-field>
                </v-col>
                <v-col cols="6" sm="6" md="2">
                    <v-text-field dense outlined
                        label="Perímetro Cefálico"
                        v-model="form.Pc"
                        hide-details="auto"
                        :error="form.errors.has('Pc')"
                        :error-messages="form.errors.get('Pc')"
                        :readonly="readMode"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="2">
                    <v-text-field dense outlined
                        label="Perímetro Abdominal"
                        v-model="form.Pab"
                        hide-details="auto"
                        :error="form.errors.has('Pab')"
                        :error-messages="form.errors.get('Pab')"
                        :readonly="readMode"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="2">
                    <v-text-field dense outlined
                        type="date"
                        readonly
                        label="Fecha Resultado Hb"
                        v-model="form.FechaUltimoResultadoHb"
                        hide-details="auto"
                        :error="form.errors.has('FechaUltimoResultadoHb')"
                        :error-messages="form.errors.get('FechaUltimoResultadoHb')"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        readonly: { type: Boolean, default: false },
    },
    
    data() {
        return {
            icon: 'mdi-stethoscope',
            title: 'EXÁMEN FÍSICO',
        }
    },

    computed:{
        readMode(){
            return this.readonly || this.form.Doc?.IsSigned
        },
    }

    
}
</script>

<style>

</style>