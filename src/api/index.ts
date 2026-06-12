import axios from "axios";

import baseURL from "./baseUrl";

const axiosInstance = axios.create({
    baseURL,
    timeout: 15000,
})

type ApiOptions ={
    data?: object,
    method?: 'get' | 'put' | 'post' | 'delete',
    params?: object,
}

export const api = async (url: string, options: ApiOptions = {}) => {
    const {data,method = 'get',params} = options

    const accessToken = typeof window !== 'undefined' ? localStorage.getItem('token') || '' : ''

    try{
        const headers: Record<string, string> = {}
        if (accessToken) {
            headers['Authorization'] = `Bearer ${accessToken}`
        }

        const response = await axiosInstance.request({
            data,
            headers,
            method,
            params,
            responseType: 'json',
            url,
        })

        return response.data
    } catch (error: any) {
        const errors = error.response?.data?.errors
        const errorMessage = errors
            ? (Array.isArray(errors) ? errors.join(", ") : errors)
            : (error.message || "An error occurred")
        throw new Error(errorMessage)
    }
}

export default api