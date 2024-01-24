<template>
    <v-row>
        <v-card-subtitle style="width: 100%" class=" font-weight-bold py-2">{{ title }}</v-card-subtitle>
        <!-- ResponsableReferencia.IdTipoDocumento -->
        <v-col cols="12" sm="6">
            <v-select dense outlined
                :items="_tiposDocumento"
                label="Tipo"
                v-model="form[formKey].IdTipoDocumento"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.IdTipoDocumento`)"
                :error-messages="form.errors.get(`${formKey}.IdTipoDocumento`)"
            ></v-select>
        </v-col>
        <!-- ResponsableReferencia.NroDocumento -->
        <v-col cols="12" sm="6">
            <v-text-field dense outlined
                label="Numero"
                v-model="form[formKey].NroDocumento"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.NroDocumento`)"
                :error-messages="form.errors.get(`${formKey}.NroDocumento`)"
            ></v-text-field>
        </v-col>
        <!-- ResponsableReferencia.ApellidosNombres -->
        <v-col cols="12">
            <v-text-field dense outlined
                label="Personal"
                v-model="form[formKey].ApellidosNombres"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.ApellidosNombres`)"
                :error-messages="form.errors.get(`${formKey}.ApellidosNombres`)"
                disabled
            ></v-text-field>
        </v-col>
        <!-- ResponsableReferencia.IdProfesion -->
        <v-col cols="12">
            <v-autocomplete dense outlined clearable
                :items="meta.profesiones"
                label="Profesion"
                v-model="form[formKey].IdProfesion"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.IdProfesion`)"
                :error-messages="form.errors.get(`${formKey}.IdProfesion`)"
                @change="changeProfesion"
            ></v-autocomplete>
        </v-col>
        <v-col cols="12">
            <v-text-field dense outlined
                label="Colegio"
                v-model="form[formKey].DescColegio"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.IdColegio`)"
                :error-messages="form.errors.get(`${formKey}.IdColegio`)"
                disabled
            ></v-text-field>
        </v-col>
    </v-row>

</template>

<script>

export default {
    props: {
        meta: { type: Object },
        form: { type: Object },
        formKey: { type: String },
        title: { type: String },
    },

    computed: {
        _tiposDocumento() {
            return this.meta.tiposDocumento.map(x => {
                return {
                    value: x.value,
                    text: `${x.value} - ${x.text}`
                }
            })
        }
    },

    methods: {
        changeProfesion() {
            if(this.form[this.formKey].IdProfesion) {
                const profesion = this.meta.profesiones.find(x => x.value == this.form[this.formKey].IdProfesion)
                this.form[this.formKey].IdColegio = profesion.IdColegio
                this.form[this.formKey].DescColegio = profesion.DescColegio
            }else {
                this.form[this.formKey].IdColegio = null
                this.form[this.formKey].DescColegio = null
            }
        }
    }
}
</script>

<style>

</style>