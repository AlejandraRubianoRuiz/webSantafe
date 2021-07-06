<template>
<div>
<b-container fluid class="p-4 bg-ligth">
  <b-row>
    <b-col>
      <b-img thumbnail fluid 
              :src="require('../assets/lam.jpg')" alt="Image 1"
              heigth="300px"
              width="300px"></b-img>
    </b-col>
    <b-col>
      <b-img thumbnail fluid :src="require('../assets/perf.jpg')" alt="Image 2" heigth="300px"
              width="300px"></b-img>
    </b-col>
    <b-col>
      <b-img thumbnail fluid :src="require('../assets/tub.jpg')" alt="Image 3" heigth="300px"
              width="300"></b-img>
    </b-col>
  </b-row>
</b-container>

</div>        
</template>
<script>
export default {
    
    
}
</script>

<style>

</style>