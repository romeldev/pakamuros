<template>
    <div>
        <!-- Formulario -->
        <v-dialog :dialog="dilaog">
            <v-card>
                <v-card-title>
                    <v-icon v-if="icon" left>{{ icon }}</v-icon>
                    {{ title }}
                </v-card-title>
                <v-card-text>
                    formulario....
                </v-card-text>
            </v-card>
        </v-dialog>

        <!-- Lista -->
        <v-card>
            <v-card>
                <v-card-title>
                    Recetas
                </v-card-title>
            </v-card>
        </v-card>
    </div>
</template>

<script>
export default {

}
</script>

<style>

</style>