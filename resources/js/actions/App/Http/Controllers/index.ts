import PostController from './PostController'
import RegisterController from './RegisterController'
import LoginController from './LoginController'
import LogoutController from './LogoutController'
const Controllers = {
    PostController: Object.assign(PostController, PostController),
RegisterController: Object.assign(RegisterController, RegisterController),
LoginController: Object.assign(LoginController, LoginController),
LogoutController: Object.assign(LogoutController, LogoutController),
}

export default Controllers