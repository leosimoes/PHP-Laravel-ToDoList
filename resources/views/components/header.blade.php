<header class="bg-gray-900">
    <nav aria-label="Global" class="mx-auto flex max-w-7xl items-center justify-between p-6 lg:px-8">
        @auth
            <div class="hidden lg:flex lg:flex-1 lg:justify-start">
                <a href="{{ route('tasks.index') }}" class="text-sm/6 font-semibold text-white">Tarefas</a>
            </div>
        @endauth
        <div class="hidden lg:flex lg:flex-1 lg:justify-end">
            @guest
                <a href="/login" class="text-sm/6 font-semibold text-white">Log in <span aria-hidden="true">&rarr;</span></a>
            @endguest
            @auth
                <a href="{{ route('logout') }}" class="text-sm/6 font-semibold text-white">Logout <span aria-hidden="true">&rarr;</span></a>
            @endauth
        </div>
    </nav>
    <el-dialog>
        <dialog id="mobile-menu" class="backdrop:bg-transparent lg:hidden">
            <div tabindex="0" class="fixed inset-0 focus:outline-none">
                <el-dialog-panel class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-gray-900 p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-100/10">
                    <div class="mt-6 flow-root">
                        <div class="-my-6 divide-y divide-white/10">
                            <div class="py-6">
                                @auth
                                    <a href="{{ route('tasks.index') }}" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-white hover:bg-white/5">Tarefas</a>
                                @endauth
                                @guest
                                    <a href="/login" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-white hover:bg-white/5">Log in</a>
                                @endguest
                                @auth
                                    <a href="{{ route('logout') }}" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-white hover:bg-white/5">Logout</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>
</header>
