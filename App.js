import React ,{useState, useEffect} from "react";
import { StyleSheet, Text, View, Textinput , Button , Flatlist }from "react-native";

export default function App(){
    const [tareas, setTareas] = useState([]);
    const[nuevaTarea, setNuevaTarea] = useState("");

    useEffect(() =>{
        cargarTareas();
    },[]);

    const cargarTareas = async ()  => {
        try{
            const response = await fetch  ("http://192.168.1.7:3000/tareas");
            const data = await response.json();
            setTareas(data);
        }catch(error){
            console.error("Error cargando tareas:", error );
        }
    };

    const agregarTarea = async () =>{
        if (!nuevaTarea.trim()) return;

        try{
            const response = await fetch ("http://192.168.1.7:3000/tareas",{
                method: "POST",
                headers: {"Content-Type":"application/json"},
                body: JSON.stringify({titulo: nuevaTarea, estado: "pendiente"}),
            });

            const data =await response.json();
            setTareas([...tareas, data]);
            setNuevaTarea("");
        }catch (error){
            console.error("Error agregando tarea:",error)
        }
    }
}