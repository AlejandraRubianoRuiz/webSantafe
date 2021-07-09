<template>
  <div>
    <p></p>
    <p>Si desea conocer el costo de nuestros servicios y/o productos, por favor seleccione alguna de lineas que manejamos: <i>Láminas o Chapas Metálicas, Perfiles o Tubos. </i></p>
    <b-container fluid class="p-4 bg-ligth">
      <b-row>
        <b-col>
          <strong><h4>~ L Á M I N A S ~</h4></strong>
          <hr width="60%" color="#A6323B" />
          <router-link to="/lam_familias">
            <b-img
              id="lam"
              thumbnail
              fluid
              :src="require('../assets/lam.jpg')"
              alt="Image 1"
              heigth="300px"
              width="300px"
            ></b-img>
          </router-link>
          <hr width="60%" color="#A6323B" />
        </b-col>
        <b-col>
          <strong><h4>~ P E R F I L E S ~</h4></strong>
          <hr width="60%" color="#A6323B" />
          <router-link to="/perf_familias">
          <b-img
          id="lam"
            thumbnail
            fluid
            :src="require('../assets/perf.jpg')"
            alt="Image 2"
            heigth="300px"
            width="300px"
          ></b-img>
          </router-link>
          <hr width="60%" color="#A6323B" />
        </b-col>
        <b-col>
          <strong><h4>~ T U B O S ~</h4></strong>
          <hr width="60%" color="#A6323B" />
          <router-link to="/tub_familias" >
          <b-img
          id="lam"
            thumbnail
            fluid
            :src="require('../assets/tub.jpg')"
            alt="Image 3"
            heigth="300px"
            width="300"
          ></b-img>
          </router-link>
          <hr width="60%" color="#A6323B" />
        </b-col>
      </b-row>
    </b-container>
  </div>
</template>

<script>
export default {};
</script>

<style>
#lam{
  border: solid #A4A6A9 2px;
}
</style>