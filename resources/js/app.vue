<template>
  <div class="p-6">
    <h1>Laravel + Vue CRUD</h1>

    <!-- CREATE -->
    <input type="text" v-model="newName" placeholder="Enter name">
    <button @click="createItem">Create</button>

    <hr>

    <!-- READ -->
    <ul>
      <li v-for="item in items" :key="item.id">
        {{ item.name }}

        <!-- UPDATE -->
        <button @click="editItem(item)">Edit</button>

        <!-- DELETE -->
        <button @click="deleteItem(item.id)">Delete</button>
      </li>
    </ul>

    <!-- UPDATE FORM -->
    <div v-if="editData">
      <input v-model="editData.name">
      <button @click="updateItem">Update</button>
    </div>

  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      items: [],
      newName: "",
      editData: null,
    }
  },
  methods: {
    getItems() {
      axios.get("/api/items").then(res => {
        this.items = res.data;
      });
    },
    createItem() {
      axios.post("/api/items", { name: this.newName }).then(() => {
        this.newName = "";
        this.getItems();
      });
    },
    deleteItem(id) {
      axios.delete(`/api/items/${id}`).then(() => this.getItems());
    },
    editItem(item) {
      this.editData = { ...item };
    },
    updateItem() {
      axios.put(`/api/items/${this.editData.id}`, this.editData)
      .then(() => {
        this.editData = null;
        this.getItems();
      });
    }
  },
  mounted() {
    this.getItems();
  }
}
</script>
