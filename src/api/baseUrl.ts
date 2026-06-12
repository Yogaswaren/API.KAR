const baseUrls = {
    development: 'http://172.30.32.147:8000/',
    staging: '',
    production: '',
    test: '',
}

const baseUrl = baseUrls[process.env.NODE_ENV || 'development']

export default baseUrl