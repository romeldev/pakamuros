<template>
    <div>

        <v-hover
            v-slot="{ hover }"
        >

            <v-card width="300" class="mx-auto" :elevation="hover ? 16 : 0" tile flat>
                <v-card-title>
                    Example
                </v-card-title>
                <v-card-text>
                    hola mundo!
                </v-card-text>
            </v-card>
        </v-hover>
    </div>
</template>

<script>
export default {

}
</script>

<style>

</style>
