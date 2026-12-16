import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\LogoutController::__invoke
 * @see app/Http/Controllers/LogoutController.php:11
 * @route '/auth/logout'
 */
const LogoutController = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: LogoutController.url(options),
    method: 'post',
})

LogoutController.definition = {
    methods: ["post"],
    url: '/auth/logout',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\LogoutController::__invoke
 * @see app/Http/Controllers/LogoutController.php:11
 * @route '/auth/logout'
 */
LogoutController.url = (options?: RouteQueryOptions) => {
    return LogoutController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\LogoutController::__invoke
 * @see app/Http/Controllers/LogoutController.php:11
 * @route '/auth/logout'
 */
LogoutController.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: LogoutController.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\LogoutController::__invoke
 * @see app/Http/Controllers/LogoutController.php:11
 * @route '/auth/logout'
 */
    const LogoutControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: LogoutController.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\LogoutController::__invoke
 * @see app/Http/Controllers/LogoutController.php:11
 * @route '/auth/logout'
 */
        LogoutControllerForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: LogoutController.url(options),
            method: 'post',
        })
    
    LogoutController.form = LogoutControllerForm
export default LogoutController