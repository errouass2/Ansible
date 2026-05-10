const express = require("express");
const bodyParser = require("body-parser");
const cors = require("cors");

const connectDB = require("./db");
const taskRoutes = require("./routes/tasks");

const app = express();

connectDB();

app.use(cors());
app.use(bodyParser.json());

app.use("/tasks", taskRoutes);

app.get("/", (req, res) => {
  res.send("Todo API is running");
});

app.listen(3000, () => {
  console.log("Server running on port 3000");
});