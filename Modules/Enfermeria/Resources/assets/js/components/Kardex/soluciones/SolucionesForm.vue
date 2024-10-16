<template>
    <v-dialog v-model="dialog" width="480" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="busy">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row dense>
                    <!-- FechaApertura -->
                    <v-col cols="12">
                        <v-text-field dense outlined type="datetime-local" label="FechaApertura"
                            v-model="form.FechaApertura" hide-details="auto" :error="form.errors.has('FechaApertura')"
                            :error-messages="form.errors.get('FechaApertura')"></v-text-field>
                    </v-col>
                    <!-- IdEmpleado -->
                    <v-col cols="12">
                        <VSelectPaginate outlined v-model="form.Empleado" ref="responsable"
                            @click:item="handleResponsable($event)" @click:clear="clearResponsable()"
                            label="Responsable" api="/enfermeria/common" service="resposableKardex"
                            :search="isNull(form.IdEmpleado)" :errors="form.errors.get('IdEmpleado')" />
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense outlined label="Piso" v-model="form.Piso" hide-details="auto"
                            :error="form.errors.has('Piso')" :error-messages="form.errors.get('Piso')"></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving">CREAR</v-btn>
                <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'" :loading="saving">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        icon: 'mdi-table',
        title: 'KARDEX',
        dialog: false,
        apiResource: '/enfermeria/kardex',
        form: new Form({
            IdSolucion: null,
            IdSeguimiento: null,
            Solucion: null,
            IdViaAdministracion: null,
            IdDosisRecetada: null,
            IdFrecuencia: null,
            DosisUnitaria: null,
            UnidadMedida: null,
            DuracionTratamiento: null,
            Insumos: [],
        })
    })

}
</script>

<style></style>
