import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\LoginController::__invoke
 * @see app/Http/Controllers/LoginController.php:15
 * @route '/auth/login'
 */
const LoginController = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: LoginController.url(options),
    method: 'post',
})

LoginController.definition = {
    methods: ["post"],
    url: '/auth/login',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\LoginController::__invoke
 * @see app/Http/Controllers/LoginController.php:15
 * @route '/auth/login'
 */
LoginController.url = (options?: RouteQueryOptions) => {
    return LoginController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\LoginController::__invoke
 * @see app/Http/Controllers/LoginController.php:15
 * @route '/auth/login'
 */
LoginController.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: LoginController.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\LoginController::__invoke
 * @see app/Http/Controllers/LoginController.php:15
 * @route '/auth/login'
 */
    const LoginControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: LoginController.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\LoginController::__invoke
 * @see app/Http/Controllers/LoginController.php:15
 * @route '/auth/login'
 */
        LoginControllerForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: LoginController.url(options),
            method: 'post',
        })
    
    LoginController.form = LoginControllerForm
export default LoginController