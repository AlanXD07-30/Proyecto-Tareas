import axios from "axios";
import Constants from "expo-constants";

//let API_URL ="http://10.32.193.189/Proyecto-Tareas";
let API_URL ="http://10.1.168.180/proyecto-tareas";

try{
    const debuggerHost =
    Constants.manifest2?.extra?.expoGo.debuggerHost ||
    Constants.expoConfig?.hostUri ||
    Constants.manifest?.debuggerHost;

    if(debuggerHost){
        const ip = debuggerHost.split(":").shift();
        API_URL =   `http://${ip}/Proyecto-Tareas`;
    }
}catch(e){
    console.warn("No se puedo obtener la IP de Expo, usando valor por defecto");
}

const api = axios.create({
    baseURL: API_URL,
    timeout: 10000,
    headers: {"Content-Type":"application/json"},
});

export const obtenerTareas =async () => {
    try{
        const {data} = await api.get("/listar_tareas.php");
        return Array.isArray(data) ? data : [];
    }catch (error){
        console.error("Error al obtener tareas:", error.message);
    }
}