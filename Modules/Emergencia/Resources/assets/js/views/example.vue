<template>
  <table border="1">
    <tr>
        <td>uno</td>
        <td>dos</td>
        <td>tres</td>
    </tr>
    <tr>
        <td>uno</td>
        <td>
            <table border=1>
                <tr>
                    <td>rojo</td>
                    <td>verde</td>
                    <td>azul</td>
                </tr>
                <tr>
                    <td>rojo</td>
                    <td>verde</td>
                    <td>azul</td>
                </tr>
            </table>
        </td>
        <td>tres</td>
    </tr>
    <tr>
        <td>uno</td>
        <td>dos</td>
        <td>tres</td>
    </tr>
  </table>
</template>

<script>
export default {

}
</script>

<style scoped>
    table {
        width: 100%;
        border-spacing: 0;
    }

   
</style>