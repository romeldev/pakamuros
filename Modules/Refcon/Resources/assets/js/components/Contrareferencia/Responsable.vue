<template>
    <v-row>
        <v-card-subtitle style="width: 100%" class=" font-weight-bold py-2">{{ title }}</v-card-subtitle>
        <!-- ResponsableReferencia.IdTipoDocumento -->
        <v-col cols="12" sm="12" md="6">
            <v-select dense outlined
                :items="_tiposDocumento"
                label="Tipo" clearable
                v-model="form[formKey].IdTipoDocumento"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.IdTipoDocumento`)"
                :error-messages="form.errors.get(`${formKey}.IdTipoDocumento`)"
            ></v-select>
        </v-col>
        <!-- ResponsableReferencia.NroDocumento -->
        <v-col cols="12" sm="12" md="6">
            <v-text-field dense outlined
                label="Numero" clearable
                v-model="form[formKey].NroDocumento"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.NroDocumento`)"
                :error-messages="form.errors.get(`${formKey}.NroDocumento`)"
                append-icon="mdi-magnify"
                @click:append="buscarResponsable()"
                :loading="searching"
                :disabled="searching"
            ></v-text-field>
        </v-col>
        <!-- _fullname -->
        <v-col cols="12">
            <v-text-field dense outlined
                label="Personal" clearable
                :value="_fullname"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.ApellidoPaterno`) || form.errors.has(`${formKey}.ApellidoMaterno`) || form.errors.has(`${formKey}.Nombres`)"
                :error-messages="form.errors.get(`${formKey}.ApellidoPaterno`) || form.errors.get(`${formKey}.ApellidoMaterno`) || form.errors.get(`${formKey}.Nombres`)"
                disabled
            ></v-text-field>
        </v-col>
        <!-- ResponsableReferencia.IdProfesion -->
        <v-col cols="12">
            <v-autocomplete dense outlined clearable
                :items="meta.profesiones"
                label="Profesión"
                v-model="form[formKey].IdProfesion"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.IdProfesion`)"
                :error-messages="form.errors.get(`${formKey}.IdProfesion`)"
                @change="changeProfesion"
            ></v-autocomplete>
        </v-col>
        <!-- IdColegio -->
        <v-col cols="12">
            <v-select dense outlined
                :items="meta.colegios"
                :label="`Colegio ${form[formKey].IdColegio||''}`"
                v-model="form[formKey].IdColegio"
                hide-details="auto" clearable
                :error="form.errors.has(`${formKey}.IdColegio`)"
                :error-messages="form.errors.get(`${formKey}.IdColegio`)"
            ></v-select>
        </v-col>
        <!-- IdTipoSexo -->
        <v-col cols="6" sm="12" md="6">
            <v-select dense outlined
                :items="meta.tiposSexo"
                label="Sexo" clearable
                v-model="form[formKey].IdTipoSexo"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.IdTipoSexo`)"
                :error-messages="form.errors.get(`${formKey}.IdTipoSexo`)"
            ></v-select>
        </v-col>
        <!-- FechaNacimiento -->
        <v-col cols="6" sm="12" md="6">
            <v-text-field dense outlined
                type="date" clearable
                label="F.Nacimiento"
                v-model="form[formKey].FechaNacimiento"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.FechaNacimiento`)"
                :error-messages="form.errors.get(`${formKey}.FechaNacimiento`)"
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

    data() {
        return {
            searching: false,
        }
    },

    computed: {
        _tiposDocumento() {
            return this.meta.tiposDocumento.map(x => {
                return {
                    value: x.value,
                    text: `${x.value} - ${x.text}`
                }
            })
        },

        _fullname() {
            let value = ''
            if(this.form[this.formKey].ApellidoPaterno) value += this.form[this.formKey].ApellidoPaterno
            if(this.form[this.formKey].ApellidoMaterno) value += ` ${this.form[this.formKey].ApellidoMaterno}`
            if(this.form[this.formKey].Nombres) value += ` ${this.form[this.formKey].Nombres}`
            return value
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
        },

        async buscarResponsable(){
            try {
                this.searching = true
                const params = {
                    IdTipoDocumento: this.form[this.formKey].IdTipoDocumento,
                    NroDocumento: this.form[this.formKey].NroDocumento,
                }
                const {data} = await axios.get('/refcon/buscar-responsable', {params})

                if(data.success) {
                    this.form[this.formKey].IdEmpleado = data.data.IdEmpleado
                    this.form[this.formKey].IdTipoDocumento = data.data.IdTipoDocumento
                    this.form[this.formKey].NroDocumento = data.data.NroDocumento
                    this.form[this.formKey].ApellidoPaterno = data.data.ApellidoPaterno
                    this.form[this.formKey].ApellidoMaterno = data.data.ApellidoMaterno
                    this.form[this.formKey].Nombres = data.data.Nombres
                    this.form[this.formKey].IdProfesion = data.data.IdProfesion
                    this.form[this.formKey].IdColegio = data.data.IdColegio
                    this.form[this.formKey].DescColegio = data.data.DescColegio
                    this.form[this.formKey].IdTipoSexo = data.data.IdTipoSexo
                    this.form[this.formKey].FechaNacimiento = data.data.FechaNacimiento
                }else {
                    this.$toast('warning', data.message)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al buscar el responsable.')
            } finally {
                this.searching = false
            }
        }
    }
}
</script>

<style>

</style>
