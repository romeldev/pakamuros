<template>
    <v-card :width="width" outlined style="position: relative;">
        <v-card-subtitle v-if="label" class="d-flex py-1">
            {{ label }}
            <v-spacer></v-spacer>
            <v-icon small @click="openImageSelect">mdi-camera</v-icon>
            <v-icon
                v-if="value"
                small fab dark
                class="ml-2" title="Eliminar Cabecera"
                @click="clearImage"
                style="cursor: pointer; color: red;"
            >mdi-delete</v-icon>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>

        <v-card-text :style="`height: ${height}px; background: none;`" class="pa-0 d-flex align-center justify-center">
            <img v-if="value" :src="value" width="100%" >
            <img v-else src="/img/no-image.png" width="100%" >
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        label: { type: String, default: null },
        width: { type: Number, default: 160 },
        height: { type: Number, default: 160 },
        value: { type: String, default: null },
    },

    data() {
        return {
            imageUrl: null,
        }
    },

    methods: {
        openImageSelect() {
             // Crear el input de tipo file en tiempo real
            const fileInput = document.createElement("input");
            fileInput.type = "file";
            fileInput.style.display = "none";

            // Agregar el evento de cambio al input creado
            fileInput.addEventListener("change", this.handleFileChange);

            // Agregar el input al DOM
            document.body.appendChild(fileInput);

            // Simular el clic en el input de tipo file
            fileInput.click();

            // Eliminar el input una vez que se ha recuperado la imagen
            document.body.removeChild(fileInput);
        },

        handleFileChange() {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    // Aquí tienes la imagen como base64
                    const base64Image = e.target.result
                    // También puedes emitir el valor base64 para que lo capture el componente padre si es necesario
                    this.$emit('input', base64Image)
                };
                reader.readAsDataURL(file);
            }
        },
        clearImage() {
            // Eliminar la imagen actual
            this.$emit("input", null);
        },
    }
}
</script>

<style>

</style>
