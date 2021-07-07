<template>
  <div>
    <hr width="80%" color="#A6323B" />
    <b-container fluid class="p-4 bg-ligth">
      <b-row>
        <b-col>
          <h4>~ L Á M I N A S ~</h4>
          <hr width="60%" color="#A6323B" />
          <router-link to="/lam_familias">
            <b-img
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
          <h4>~ P E R F I L E S ~</h4>
          <hr width="60%" color="#A6323B" />
          <router-link to="/perf_familias">
          <b-img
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
          <h4>~ T U B O S ~</h4>
          <hr width="60%" color="#A6323B" />
          <router-link to="/tub_familias" >
          <b-img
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
</style>